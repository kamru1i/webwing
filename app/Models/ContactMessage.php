<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = [
        'reference_code',
        'name',
        'email',
        'phone',
        'company',
        'service_interest',
        'budget',
        'message',
        'status',
        'ip_address',
    ];

    public static function generateReferenceCode(): string
    {
        $year = date('Y');

        do {
            $sequence = str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT);
            $code = "WW-{$year}-{$sequence}";
        } while (self::query()->where('reference_code', $code)->exists());

        return $code;
    }
}
