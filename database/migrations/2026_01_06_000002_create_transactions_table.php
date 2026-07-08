<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->increments('id');
            $table->date('transaction_date');
            $table->enum('type', ['income', 'expense']);
            $table->decimal('amount', 15, 2);
            $table->text('description');
            $table->unsignedInteger('category_id');
            $table->unsignedInteger('user_id');
            $table->timestamps();

            $table->index('transaction_date', 'idx_date');
            $table->index('type', 'idx_type');
            $table->index('category_id', 'idx_category');
            $table->index('user_id', 'idx_user');

            $table->foreign('category_id', 'transactions_ibfk_1')->references('id')->on('categories');
            $table->foreign('user_id', 'transactions_ibfk_2')->references('id')->on('users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
