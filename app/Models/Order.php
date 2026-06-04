<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'invoice_number',
        'customer_name',
        'customer_email',
        'customer_phone',
        'address',
        'city',
        'province',
        'postal_code',
        'note',
        'total_price',
        'order_status',
        'payment_method',
        'payment_status',
        'payment_proof',
        'tracking_number',
        'shipped_at',
    ];

    protected $casts = [
        'total_price' => 'integer',
    ];

    // ===== Accessors =====

    public function getFormattedTotalAttribute(): string
    {
        return 'Rp ' . number_format($this->total_price, 0, ',', '.');
    }

    public function getOrderStatusLabelAttribute(): string
    {
        return match ($this->order_status) {
            'pending_payment'      => 'Menunggu Pembayaran',
            'waiting_confirmation' => 'Menunggu Konfirmasi',
            'paid'                 => 'Pembayaran Dikonfirmasi',
            'processing'           => 'Sedang Diproses',
            'shipped'              => 'Dikirim',
            'completed'            => 'Selesai',
            'cancelled'            => 'Dibatalkan',
            default                => ucfirst($this->order_status),
        };
    }

    public function getOrderStatusClassAttribute(): string
    {
        return match ($this->order_status) {
            'pending_payment'      => 'status-pending',
            'waiting_confirmation' => 'status-waiting',
            'paid'                 => 'status-paid',
            'processing'           => 'status-processing',
            'shipped'              => 'status-shipped',
            'completed'            => 'status-completed',
            'cancelled'            => 'status-cancelled',
            default                => 'status-pending',
        };
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return match ($this->payment_status) {
            'unpaid'               => 'Belum Bayar',
            'waiting_confirmation' => 'Menunggu Konfirmasi',
            'paid'                 => 'Lunas',
            'rejected'             => 'Ditolak',
            default                => ucfirst($this->payment_status),
        };
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return match ($this->payment_method) {
            'bank_transfer' => 'Transfer Bank',
            'qris'          => 'QRIS',
            'cod'           => 'COD (Bayar di Tempat)',
            default         => ucfirst($this->payment_method),
        };
    }

    public function getPaymentProofUrlAttribute(): ?string
    {
        return $this->payment_proof ? asset('storage/' . $this->payment_proof) : null;
    }

    // ===== Static Helpers =====

    /**
     * Generate invoice number otomatis: AS-INV-YYYY-XXXX
     */
    public static function generateInvoiceNumber(): string
    {
        $year  = now()->format('Y');
        $prefix = 'AS-INV-' . $year . '-';

        $last = self::where('invoice_number', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->first();

        $nextNumber = 1;
        if ($last) {
            $lastNumber = (int) substr($last->invoice_number, strlen($prefix));
            $nextNumber = $lastNumber + 1;
        }

        return $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    // ===== Relationships =====

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
