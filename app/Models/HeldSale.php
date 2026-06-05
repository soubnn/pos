<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HeldSale extends Model
{
    protected $fillable = [
        'customer_id',
        'cart_data',
        'reference',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'cart_data' => 'array',
        ];
    }

    // ── Relationships ─────────────────────────────────────────────

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
