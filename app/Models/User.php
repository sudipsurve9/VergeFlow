<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Traits\HasClientScope;
use App\Traits\MultiTenant;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasClientScope, MultiTenant;

    /**
     * Override newQuery to ensure correct database connection
     */
    public function newQuery()
    {
        // If an explicit connection has already been set (e.g., via User::on('main'))
        // then respect it and do NOT override with tenant/default connection.
        if ($this->getConnectionName()) {
            return parent::newQuery();
        }

        // Otherwise, force use of tenant connection if available, else use current default
        if (app()->bound('tenant.connection')) {
            $this->setConnection(app('tenant.connection'));
        } elseif (config('database.default') !== 'main') {
            $this->setConnection(config('database.default'));
        }

        return parent::newQuery();
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
        'is_active',
        'profile_image',
        'client_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * Check if user is admin (includes both company admin and super admin)
     * For backward compatibility
     */
    public function isAdmin()
    {
        return $this->role === 'admin' || $this->role === 'super_admin';
    }

    /**
     * Check if user is super admin (system-level, no client_id)
     */
    public function isSuperAdmin()
    {
        return $this->role === 'super_admin';
    }

    /**
     * Check if user is company-level admin (admin with client_id)
     * This is the TrackMate-style: company admins belong to a specific company
     */
    public function isClientAdmin()
    {
        return $this->role === 'admin' && $this->client_id !== null;
    }

    /**
     * Check if user is ONLY company admin (not super admin)
     * Used for admin panel access control
     */
    public function isCompanyAdmin()
    {
        return $this->role === 'admin' && $this->client_id !== null && !$this->isSuperAdmin();
    }

    public function hasValidClient()
    {
        return $this->isSuperAdmin() || ($this->client_id !== null);
    }

    public function getClientId()
    {
        if ($this->isSuperAdmin()) {
            return null; // Super admin can access all clients
        }
        return $this->client_id;
    }

    public function customer()
    {
        return $this->hasOne(Customer::class);
    }

    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    public function reviews()
    {
        return $this->hasMany(ProductReview::class);
    }

    public function wishlist()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function recentlyViewed()
    {
        return $this->hasMany(RecentlyViewed::class);
    }

    public function scopeForClient($query, $clientId)
    {
        return $query->where('client_id', $clientId);
    }

    public function scopeSuperAdmins($query)
    {
        return $query->where('role', 'super_admin');
    }

    public function scopeClientAdmins($query)
    {
        return $query->where('role', 'admin')->whereNotNull('client_id');
    }
}
