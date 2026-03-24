<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Laravel\Scout\Searchable;

class Product extends Model
{
    use HasFactory, SoftDeletes, Searchable;

    protected $fillable = [
        'name', 'slug', 'description', 'price', 'stock',
        'brand', 'type', 'primary_photo', 'category_id',
        'is_featured', 'status',
    ];

    protected $casts = [
        'price'       => 'decimal:2',
        'is_featured' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(fn ($m) => $m->slug = Str::slug($m->name));
        static::updating(fn ($m) => $m->slug = Str::slug($m->name));
    }

    // ── Scout ────────────────────────────────────────────────────
    public function toSearchableArray(): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'description' => $this->description,
            'brand'       => $this->brand,
        ];
    }

    // ── Relationships ────────────────────────────────────────────
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function photos()
    {
        return $this->hasMany(ProductPhoto::class)->orderBy('order');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // ── Scopes ───────────────────────────────────────────────────
    public function scopeActive($q)
    {
        return $q->where('status', 'active');
    }

    public function scopeFilterByPrice($q, $min = null, $max = null)
    {
        if ($min !== null) $q->where('price', '>=', $min);
        if ($max !== null) $q->where('price', '<=', $max);
        return $q;
    }

    // ── Helpers ──────────────────────────────────────────────────
    public function primaryPhotoUrl(): string
    {
        return $this->primary_photo
            ? asset('storage/' . $this->primary_photo)
            : asset('images/default-product.png');
    }

    public function averageRating(): float
    {
        return round($this->reviews()->avg('rating') ?? 0, 1);
    }

    public function totalSold(): int
    {
        return $this->orderItems()->sum('quantity');
    }
}
