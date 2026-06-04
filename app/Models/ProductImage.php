<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'image_path',
        'image_type',
        'is_main',
        'sort_order',
    ];

    protected $casts = [
        'is_main' => 'boolean',
    ];

    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->image_path);
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->image_type) {
            'front'  => 'Tampak Depan',
            'back'   => 'Tampak Belakang',
            'detail' => 'Detail Bahan',
            'model'  => 'Model',
            default  => 'Lainnya',
        };
    }

    // ===== Relationships =====

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
