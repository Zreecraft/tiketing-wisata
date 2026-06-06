<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    protected $fillable = [
        'transaction_code',
        'wahana_id',
        'buyer_name',
        'buyer_email',
        'buyer_phone',
        'visit_date',
        'quantity',
        'total_price',
        'status',
    ];

    protected $casts = [
        'visit_date' => 'date',
        'total_price' => 'decimal:2',
    ];

    /**
     * Get the wahana for this transaction.
     */
    public function wahana(): BelongsTo
    {
        return $this->belongsTo(Wahana::class);
    }

    /**
     * Get all tickets for this transaction.
     */
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    /**
     * Generate unique transaction code.
     */
    public static function generateCode(): string
    {
        $date = now()->format('Ymd');
        $random = strtoupper(substr(uniqid(), -4));
        $code = "TRX-{$date}-{$random}";

        while (self::where('transaction_code', $code)->exists()) {
            $random = strtoupper(substr(uniqid(), -4));
            $code = "TRX-{$date}-{$random}";
        }

        return $code;
    }
}
