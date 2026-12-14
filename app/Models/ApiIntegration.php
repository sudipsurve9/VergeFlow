<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApiIntegration extends Model
{
    protected $connection = 'main';

    protected $fillable = [
        'client_id',
        'type',
        'email',
        'password',
        'curl_command',
        'meta',
        'updated_by',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function getPasswordAttribute(?string $value): ?string
    {
        if (!$value) {
            return null;
        }

        try {
            return decrypt($value, false);
        } catch (\Throwable $e) {
            return $value;
        }
    }

    public function setPasswordAttribute(?string $value): void
    {
        $this->attributes['password'] = $value ? encrypt($value) : null;
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
