<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
    Schema::create('spending_limits', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->decimal('monthly_budget', 15, 2);
        $table->decimal('current_spent', 15, 2)->default(0);
        $table->boolean('requires_confirmation')->default(false); // Jeda waktu konfirmasi
        $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spending_limits');
    }
};
