<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TransactionController extends Controller
{
    // Konstanta untuk kategori yang boleh diakses oleh staff
    private const STAFF_ALLOWED_CATEGORY_IDS = [1, 2, 4];

    // Helper method untuk mendapatkan user yang sedang login dengan type safety
    private function currentUser(): User
    {
        $user = Auth::user();
        if (!$user instanceof User) {
            abort(401); // Unauthorized jika tidak ada user
        }

        return $user;
    }

    // Helper method untuk mendapatkan ID user yang sedang login
    private function currentUserId(): int
    {
        $userId = Auth::id();
        if (!is_int($userId)) {
            abort(401); // Unauthorized jika ID tidak valid
        }

        return $userId;
    }

    // Validasi apakah user berhak mengelola transaksi tertentu
    private function ensureCanManage(Transaction $transaction): void
    {
        $user = $this->currentUser();

        // Owner bisa mengelola semua transaksi
        if ($user->isOwner()) {
            return;
        }

        // Staff hanya bisa mengelola transaksi mereka sendiri
        $transactionUserId = (int) $transaction->getAttribute('user_id');
        $userId = (int) $user->getKey();

        if ($transactionUserId !== $userId) {
            abort(403); // Forbidden jika bukan transaksi miliknya
        }
    }

    // Menampilkan daftar transaksi dengan berbagai filter
    public function index(Request $request): View
    {
        // Ambil parameter filter dari request
        $search = $request->filled('q') ? (string) $request->input('q') : null;
        $type = $request->filled('type') ? (string) $request->input('type') : null;
        $categoryId = $request->integer('category_id');
        $start = $request->date('start_date');
        $end = $request->date('end_date');

        $user = $this->currentUser();
        $isOwner = $user->isOwner();

        // Query transaksi dengan eager loading dan filter
        $transactions = Transaction::query()
            ->with(['category', 'user']) // Load relasi untuk menghindari N+1
            ->when(!$isOwner, fn (Builder $query) => $query->where('user_id', $this->currentUserId()))
            ->when(in_array($type, ['income', 'expense'], true), fn (Builder $query) => $query->where('type', $type))
            ->when($categoryId !== null, fn (Builder $query) => $query->where('category_id', $categoryId))
            ->when($start !== null, fn (Builder $query) => $query->whereDate('transaction_date', '>=', $start))
            ->when($end !== null, fn (Builder $query) => $query->whereDate('transaction_date', '<=', $end))
            ->when($search !== null && $search !== '', fn (Builder $query) => $query->where('description', 'like', "%{$search}%"))
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->appends($request->query()); // Pertahankan parameter filter di pagination

        // Query kategori dengan filter untuk staff
        $categoriesQuery = Category::query()->orderBy('type')->orderBy('name');
        if (!$isOwner) {
            $categoriesQuery->whereIn('id', self::STAFF_ALLOWED_CATEGORY_IDS);
        }
        $categories = $categoriesQuery->get();

        return view('transactions.index', [
            'transactions' => $transactions,
            'categories' => $categories,
            'q' => $search,
            'type' => $type,
            'categoryId' => $categoryId,
            'startDate' => $request->input('start_date'),
            'endDate' => $request->input('end_date'),
        ]);
    }

    // Menampilkan form untuk membuat transaksi baru
    public function create(Request $request): View
    {
        $type = $request->filled('type') ? (string) $request->input('type') : null;
        $user = $this->currentUser();
        $isOwner = $user->isOwner();

        // Query kategori dengan filter untuk staff
        $categoriesQuery = Category::query()->orderBy('type')->orderBy('name');
        if (!$isOwner) {
            $categoriesQuery->whereIn('id', self::STAFF_ALLOWED_CATEGORY_IDS);
        }
        $categories = $categoriesQuery->get();

        return view('transactions.create', [
            'categories' => $categories,
            'type' => $type,
        ]);
    }

    // Menyimpan transaksi baru ke database
    public function store(Request $request): RedirectResponse
    {
        // Validasi input form
        $data = $request->validate([
            'transaction_date' => ['required', 'date'],
            'type' => ['required', 'in:income,expense'],
            'amount' => ['required', 'numeric', 'min:0'],
            'description' => ['required', 'string'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
        ]);

        $user = $this->currentUser();
        $isOwner = $user->isOwner();
        
        // Validasi kategori untuk staff (hanya kategori tertentu)
        if (!$isOwner && !in_array((int) $data['category_id'], self::STAFF_ALLOWED_CATEGORY_IDS, true)) {
            return back()->withInput()->withErrors(['category_id' => 'Kategori tidak tersedia untuk akun staff.']);
        }

        // Validasi kesesuaian kategori dengan tipe transaksi
        $category = Category::findOrFail($data['category_id']);
        if ($category->type !== $data['type']) {
            return back()->withInput()->withErrors(['category_id' => 'Kategori tidak sesuai dengan tipe transaksi.']);
        }

        // Tambahkan user_id ke data transaksi
        $data['user_id'] = $this->currentUserId();

        // Buat transaksi baru
        Transaction::create($data);

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil ditambahkan.');
    }

    // Menampilkan form edit transaksi
    public function edit(Transaction $transaction): View
    {
        $this->ensureCanManage($transaction); // Validasi hak akses

        $user = $this->currentUser();
        $isOwner = $user->isOwner();

        // Query kategori dengan filter untuk staff
        $categoriesQuery = Category::query()->orderBy('type')->orderBy('name');
        if (!$isOwner) {
            $categoriesQuery->whereIn('id', self::STAFF_ALLOWED_CATEGORY_IDS);
        }
        $categories = $categoriesQuery->get();

        return view('transactions.edit', [
            'transaction' => $transaction,
            'categories' => $categories,
        ]);
    }

    // Memperbarui transaksi yang sudah ada
    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        $this->ensureCanManage($transaction); // Validasi hak akses

        // Validasi input form (sama dengan store)
        $data = $request->validate([
            'transaction_date' => ['required', 'date'],
            'type' => ['required', 'in:income,expense'],
            'amount' => ['required', 'numeric', 'min:0'],
            'description' => ['required', 'string'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
        ]);

        $user = $this->currentUser();
        $isOwner = $user->isOwner();
        
        // Validasi kategori untuk staff
        if (!$isOwner && !in_array((int) $data['category_id'], self::STAFF_ALLOWED_CATEGORY_IDS, true)) {
            return back()->withInput()->withErrors(['category_id' => 'Kategori tidak tersedia untuk akun staff.']);
        }

        // Validasi kesesuaian kategori dengan tipe transaksi
        $category = Category::findOrFail($data['category_id']);
        if ($category->type !== $data['type']) {
            return back()->withInput()->withErrors(['category_id' => 'Kategori tidak sesuai dengan tipe transaksi.']);
        }

        // Update transaksi
        $transaction->update($data);

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil diperbarui.');
    }

    // Menghapus transaksi
    public function destroy(Transaction $transaction): RedirectResponse
    {
        $this->ensureCanManage($transaction); // Validasi hak akses

        $transaction->delete();

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dihapus.');
    }
}