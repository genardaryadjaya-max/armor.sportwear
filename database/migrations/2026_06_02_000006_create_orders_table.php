<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('invoice_number')->unique(); // GAD-INV-2026-0001
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone');
            $table->text('address');
            $table->string('city');
            $table->string('province');
            $table->string('postal_code');
            $table->text('note')->nullable();
            $table->unsignedBigInteger('total_price');
            $table->enum('order_status', [
                'pending_payment',
                'waiting_confirmation',
                'paid',
                'processing',
                'shipped',
                'completed',
                'cancelled',
            ])->default('pending_payment');
            $table->enum('payment_method', [
                'bank_transfer',
                'qris',
                'cod',
            ])->default('bank_transfer');
            $table->enum('payment_status', [
                'unpaid',
                'waiting_confirmation',
                'paid',
                'rejected',
            ])->default('unpaid');
            $table->string('payment_proof')->nullable(); // path ke bukti bayar
            $table->string('tracking_number')->nullable(); // nomor resi pengiriman
            $table->timestamp('shipped_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
