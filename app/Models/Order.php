<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'order_number', 'user_id', 'subtotal', 'tax', 'total',
        'shipping_address', 'shipping_phone', 'shipping_name',
        'payment_method', 'payment_status', 'status', 'notes',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($order) {
            $order->order_number = 'GHD-' . strtoupper(uniqid());
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function isDelivered(): bool
    {
        return $this->status === 'delivered';
    }

    public static function statusBadgeClass(string $status): string
    {
        return match ($status) {
            'pending'    => 'badge-warning',
            'confirmed'  => 'badge-info',
            'processing' => 'badge-primary',
            'shipped'    => 'badge-secondary',
            'delivered'  => 'badge-success',
            'cancelled'  => 'badge-danger',
            default      => 'badge-light',
        };
    }
}
