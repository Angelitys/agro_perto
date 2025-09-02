<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Address extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'street',
        'number',
        'complement',
        'neighborhood',
        'city',
        'state',
        'postal_code',
        'country',
        'is_default'
    ];

    protected $casts = [
        'is_default' => 'boolean'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function getFullAddressAttribute()
    {
        $address = $this->street . ', ' . $this->number;
        
        if ($this->complement) {
            $address .= ', ' . $this->complement;
        }
        
        $address .= ', ' . $this->neighborhood . ', ' . $this->city . ' - ' . $this->state;
        $address .= ', CEP: ' . $this->postal_code;
        
        return $address;
    }
}
