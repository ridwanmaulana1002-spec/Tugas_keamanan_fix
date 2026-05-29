<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            // Perbaikan untuk foreign key:
            $table->foreignId('CategoryID')->constrained('categories')->onDelete('cascade'); // Nama tabel 'categories'
            $table->string('nameroom');
            $table->text('Deskripsi')->nullable(); // Menambahkan kolom Deskripsi, bisa kosong
            $table->enum('kondisi', ['baik', 'rusak', 'perbaikan']);
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
