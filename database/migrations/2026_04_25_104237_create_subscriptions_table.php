<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
    {
    Schema::create('subscriptions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('service_name'); // misal: Netflix, Spotify
        $table->decimal('billing_amount', 15, 2);
        $table->integer('billing_date'); // Tanggal tagihan tiap bulan
        $table->boolean('is_blocked')->default(false); // Fitur blokir potongan
        $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
