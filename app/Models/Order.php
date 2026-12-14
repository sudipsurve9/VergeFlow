<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ProductReview;
use App\Traits\MultiTenant;

class Order extends Model
{
    use HasFactory, MultiTenant;
    
    /**
     * Override newQuery to ensure correct database connection
     */
    public function newQuery()
    {
        // Force use of tenant connection if available
        if (app()->bound('tenant.connection')) {
            $this->setConnection(app('tenant.connection'));
        } elseif (config('database.default') !== 'main') {
            $this->setConnection(config('database.default'));
        }
        
        return parent::newQuery();
    }

    protected $fillable = [
        'user_id',
        'order_number',
        'status',
        'total_amount',
        'subtotal',
        'tax_amount',
        'shipping_amount',
        'discount_amount',
        'payment_method',
        'payment_status',
        'shipping_address',
        'billing_address',
        'notes',
        'tracking_number',
        'courier_name',
        'delivery_status',
        'refund_amount',
        'refund_reason',
        'client_id'
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'shipping_amount' => 'decimal:2',
        'refund_amount' => 'decimal:2',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public static function generateOrderNumber()
    {
        return 'ORD-' . date('Ymd') . '-' . strtoupper(uniqid());
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'pending' => 'badge-warning',
            'processing' => 'badge-info',
            'shipped' => 'badge-primary',
            'delivered' => 'badge-success',
            'cancelled' => 'badge-danger'
        ];

        return $badges[$this->status] ?? 'badge-secondary';
    }

    public function statusHistories()
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    public function statusHistory()
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    public function reviews()
    {
        return $this->hasMany(ProductReview::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function shippingAddress()
    {
        if ($this->shipping_address && ctype_digit((string) $this->shipping_address)) {
            return $this->belongsTo(Address::class, 'shipping_address');
        }

        return $this->belongsTo(Address::class, 'shipping_address')->whereRaw('0 = 1');
    }

    public function shippingAddressRecord(): ?Address
    {
        if ($this->shipping_address && ctype_digit((string) $this->shipping_address)) {
            return Address::find((int) $this->shipping_address);
        }

        return null;
    }

    public function getShippingAddressTextAttribute(): string
    {
        if ($record = $this->shippingAddressRecord()) {
            return $record->getFormattedAddress();
        }

        return (string) ($this->shipping_address ?? '');
    }

    public function billingAddressRecord(): ?Address
    {
        if ($this->billing_address && ctype_digit((string) $this->billing_address)) {
            return Address::find((int) $this->billing_address);
        }

        return null;
    }

    public function getBillingAddressTextAttribute(): string
    {
        if ($record = $this->billingAddressRecord()) {
            return $record->getFormattedAddress();
        }

        return (string) ($this->billing_address ?? '');
    }

    public function billingAddress()
    {
        if ($this->billing_address && ctype_digit((string) $this->billing_address)) {
            return $this->belongsTo(Address::class, 'billing_address');
        }

        return $this->belongsTo(Address::class, 'billing_address')->whereRaw('0 = 1');
    }

}
