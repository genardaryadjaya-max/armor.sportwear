<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->enum('category', ['football', 'futsal', 'esports', 'training'])->default('football');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('base_price'); // harga dasar jersey
            $table->unsignedBigInteger('custom_price')->default(15000); // biaya custom nama + nomor
            $table->string('material')->nullable(); // bahan jersey
            $table->text('care_instruction')->nullable(); // cara perawatan
            $table->text('size_guide')->nullable(); // panduan ukuran
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
