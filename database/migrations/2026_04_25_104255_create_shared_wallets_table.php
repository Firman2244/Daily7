<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Induk: Dompet Kas Bersama
        Schema::create('shared_wallets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('shared_balance', 15, 2)->default(0);
            $table->integer('required_approvals')->default(2); // Butuh 2 orang buat cairin
            $table->timestamps();
        });

        // 2. Tabel Relasi (Pivot): Nyambungin User ke Kas Tertentu
        Schema::create('shared_wallet_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shared_wallet_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('role')->default('member'); // Bisa di-set 'admin' atau 'member'
            $table->timestamps();
        });

        // 3. Tabel Permintaan Pencairan (Withdrawal)
        Schema::create('shared_withdrawals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shared_wallet_id')->constrained()->onDelete('cascade');
            // requester_id ngambil referensi dari tabel users
            $table->foreignId('requester_id')->constrained('users')->onDelete('cascade');
            $table->decimal('amount', 15, 2);
            $table->integer('current_approvals')->default(0);
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Drop tabel harus dari "anak" ke "induk" biar nggak kena Error 150 Foreign Key
        Schema::dropIfExists('shared_withdrawals');
        Schema::dropIfExists('shared_wallet_user');
        Schema::dropIfExists('shared_wallets');
    }
};
