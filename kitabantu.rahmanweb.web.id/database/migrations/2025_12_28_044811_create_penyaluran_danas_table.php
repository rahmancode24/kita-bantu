<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penyaluran_danas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bantuan_id')->constrained('bantuans')->onDelete('cascade');
            $table->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();

            $table->date('tanggal');
            $table->bigInteger('jumlah');
            $table->string('bukti')->nullable(); // path file
            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penyaluran_danas');
    }
};
