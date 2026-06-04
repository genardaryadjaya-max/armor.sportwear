<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'category',
        'description',
        'base_price',
        'custom_price',
        'material',
        'care_instruction',
        'size_guide',
        'is_active',
    ];

    protected $casts = [
        'is_active'    => 'boolean',
        'base_price'   => 'integer',
        'custom_price' => 'integer',
    ];

    // ===== Accessors =====

    /**
     * Format harga dasar ke rupiah
     */
    public function getFormattedBasePriceAttribute(): string
    {
        return 'Rp ' . number_format($this->base_price, 0, ',', '.');
    }

    /**
     * Format kategori untuk tampilan
     */
    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'football' => 'Football Jersey',
            'futsal'   => 'Futsal Jersey',
            'esports'  => 'Esports Jersey',
            'training' => 'Training Jersey',
            default    => ucfirst($this->category),
        };
    }

    /**
     * URL gambar utama produk
     */
    public function getMainImageUrlAttribute(): string
    {
        $main = $this->images()->where('is_main', true)->first();
        if ($main) {
            return asset('storage/' . $main->image_path);
        }
        // fallback ke gambar pertama
        $first = $this->images()->orderBy('sort_order')->first();
        return $first
            ? asset('storage/' . $first->image_path)
            : asset('images/placeholder-jersey.png');
    }

    // ===== Scopes =====

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $category ? $query->where('category', $category) : $query;
    }

    // ===== Relationships =====

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function mainImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_main', true);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // ===== Boot =====

    protected static function boot()
    {
        parent::boot();

        // Auto-generate slug dari nama produk
        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
        });
    }
}
