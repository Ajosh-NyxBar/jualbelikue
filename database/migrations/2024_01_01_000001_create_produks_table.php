<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produks', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('deskripsi');
            $table->decimal('harga', 12, 2);
            $table->string('gambar')->nullable();
            $table->string('kategori')->default('kue');
            $table->integer('stok')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();

            $table->index('nama');
            $table->index('kategori');
            $table->index('aktif');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};
