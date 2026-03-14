<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Donatur
            $table->foreignId('bantuan_id')->constrained()->onDelete('cascade'); // Bantuan yang didonasikan
            $table->decimal('jumlah', 15, 2); // Nominal donasi
            $table->string('metode')->default('transfer'); // Transfer / e-wallet
            $table->string('status')->default('pending'); // pending, sukses, gagal
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donasis');
    }
};
