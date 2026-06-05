<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'company_name',
        'address',
        'phone',
        'logo',
        'tax_percentage',
        'currency',
        'receipt_footer',
    ];

    protected function casts(): array
    {
        return [
            'tax_percentage' => 'decimal:2',
        ];
    }

    /**
     * Get a setting value or default.
     */
    public static function get(string $key, $default = null)
    {
        $settings = self::first();
        if (!$settings) return $default;
        return $settings->{$key} ?? $default;
    }
}
