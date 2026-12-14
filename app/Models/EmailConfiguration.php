<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Email Configuration Model
 * 
 * Stores email configurations in COMPANY databases (matching TrackMate structure)
 * Each company can have multiple email configurations (billing, operations, etc.)
 */
class EmailConfiguration extends Model
{
    use HasFactory;

    /**
     * The connection name for the model.
     * Uses current client database connection (set dynamically)
     */
    protected $connection = null; // Will be set dynamically based on client context

    protected $table = 'email_configuration';

    protected $fillable = [
        'status',
        'name',
        'from_name',
        'email_id',
        'password',
        'email_host',
        'email_port',
        'email_protocol',
        'created_by',
        'modified_by',
    ];

    protected $casts = [
        'status' => 'integer',
        'created_date' => 'datetime',
        'modified_date' => 'datetime',
    ];

    /**
     * Get active email configurations
     */
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    /**
     * Get configuration by name
     */
    public function scopeByName($query, $name)
    {
        return $query->where('name', $name)->where('status', 1);
    }

    /**
     * Check if configuration is active
     */
    public function isActive()
    {
        return $this->status == 1;
    }

    /**
     * Get SMTP configuration array
     */
    public function getSmtpConfig()
    {
        return [
            'host' => $this->email_host,
            'port' => $this->email_port,
            'username' => $this->email_id,
            'password' => $this->password,
            'encryption' => strtolower($this->email_protocol),
            'from' => [
                'address' => $this->email_id,
                'name' => $this->from_name,
            ],
        ];
    }
}

