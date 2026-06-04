<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'cart_id',
        'product_id',
        'badge_id',
        'custom_name',
        'custom_number',
        'size',
        'quantity',
        'unit_price',
        'custom_price',
        'badge_price',
        'subtotal',
        'note',
    ];

    protected $casts = [
        'unit_price'   => 'integer',
        'custom_price' => 'integer',
        'badge_price'  => 'integer',
        'subtotal'     => 'integer',
        'quantity'     => 'integer',
    ];

    /**
     * Hitung ulang subtotal
     */
    public function recalculate(): void
    {
        $this->subtotal = ($this->unit_price + $this->custom_price + $this->badge_price) * $this->quantity;
        $this->save();
    }

    public function getFormattedSubtotalAttribute(): string
    {
        return 'Rp ' . number_format($this->subtotal, 0, ',', '.');
    }

    public function getHasCustomAttribute(): bool
    {
        return !empty($this->custom_name) || !empty($this->custom_number);
    }

    // ===== Relationships =====

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function badge()
    {
        return $this->belongsTo(Badge::class);
    }
}
