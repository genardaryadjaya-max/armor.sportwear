<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cart_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('badge_id')->nullable()->constrained()->nullOnDelete();
            $table->string('custom_name')->nullable();   // nama custom di punggung jersey
            $table->string('custom_number')->nullable(); // nomor custom di punggung jersey
            $table->enum('size', ['S', 'M', 'L', 'XL', 'XXL', '3XL']);
            $table->unsignedInteger('quantity')->default(1);
            $table->unsignedBigInteger('unit_price');    // base_price produk saat ditambah
            $table->unsignedBigInteger('custom_price');  // biaya custom (0 jika polos)
            $table->unsignedBigInteger('badge_price');   // harga badge (0 jika no badge)
            $table->unsignedBigInteger('subtotal');      // (unit+custom+badge) * qty
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};
