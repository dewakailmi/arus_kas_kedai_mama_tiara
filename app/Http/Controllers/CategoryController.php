<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Menampilkan daftar kategori dengan filter dan pagination
    public function index(Request $request)
    {
        $type = $request->input('type'); // Ambil parameter filter tipe (income/expense)

        $categories = Category::query()
            // Filter berdasarkan tipe jika valid (income/expense)
            ->when(in_array($type, ['income', 'expense'], true), fn ($q) => $q->where('type', $type))
            ->withCount('transactions')
            // Urutkan berdasarkan tipe lalu nama
            ->orderBy('type')
            ->orderBy('name')
            // Pagination dengan 10 item per halaman
            ->paginate(10)
            // Pertahankan query string untuk pagination dan filter
            ->withQueryString();

        return view('categories.index', [
            'categories' => $categories,
            'type' => $type, // Kirim tipe filter ke view
        ]);
    }

    // Menampilkan form untuk membuat kategori baru
    public function create()
    {
        return view('categories.create');
    }

    // Menyimpan kategori baru ke database
    public function store(Request $request)
    {
        // Validasi input form
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', 'in:income,expense'], // Hanya income atau expense
            'description' => ['nullable', 'string'],
        ]);

        // Buat kategori baru
        Category::create($data);

        // Redirect dengan pesan sukses
        return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    // Menampilkan form edit untuk kategori tertentu
    public function edit(Category $category)
    {
        return view('categories.edit', ['category' => $category]);
    }

    // Memperbarui data kategori yang sudah ada
    public function update(Request $request, Category $category)
    {
        // Validasi input form (sama dengan store)
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', 'in:income,expense'],
            'description' => ['nullable', 'string'],
        ]);

        // Update data kategori
        $category->update($data);

        // Redirect dengan pesan sukses
        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    // Menghapus kategori dari database
    public function destroy(Category $category)
    {
        // Cek apakah kategori sudah digunakan di transaksi
        if ($category->transactions()->exists()) {
            // Jika sudah digunakan, kembalikan dengan pesan error
            return back()->with('error', 'Kategori tidak bisa dihapus karena sudah dipakai transaksi.');
        }

        // Hapus kategori jika tidak digunakan
        $category->delete();

        // Redirect dengan pesan sukses
        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus.');
    }
}