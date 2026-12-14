<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    /**
     * Use tenant connection when available, so coupons are client-specific.
     */
    public function newQuery()
    {
        if (!$this->getConnectionName()) {
            if (app()->bound('tenant.connection')) {
                $this->setConnection(app('tenant.connection'));
            } elseif (config('database.default') !== 'main') {
                $this->setConnection(config('database.default'));
            }
        }
        return parent::newQuery();
    }

    protected $fillable = [
        'code',
        'name',
        'description',
        'type',
        'value',
        'minimum_amount',
        'maximum_discount',
        'usage_limit',
        'usage_limit_per_user',
        'used_count',
        'start_date',
        'end_date',
        'is_active',
        'first_time_only',
        'status',
        'client_id',
        'applicable_categories',
        'applicable_products',
        'excluded_products',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'first_time_only' => 'boolean',
        'start_date' => 'date',
        'end_date' => 'date',
        'value' => 'decimal:2',
        'minimum_amount' => 'decimal:2',
        'maximum_discount' => 'decimal:2',
    ];
}
