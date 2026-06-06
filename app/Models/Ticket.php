<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    protected $fillable = [
        'transaction_id',
        'ticket_code',
        'status',
        'scanned_at',
    ];

    protected $casts = [
        'scanned_at' => 'datetime',
    ];

    /**
     * Get the transaction this ticket belongs to.
     */
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    /**
     * Generate unique ticket code.
     */
    public static function generateCode(): string
    {
        $random = strtoupper(bin2hex(random_bytes(4)));
        $code = "TKT-{$random}";

        while (self::where('ticket_code', $code)->exists()) {
            $random = strtoupper(bin2hex(random_bytes(4)));
            $code = "TKT-{$random}";
        }

        return $code;
    }

    /**
     * Check if ticket has been used.
     */
    public function isUsed(): bool
    {
        return $this->status === 'Sudah Digunakan';
    }

    /**
     * Mark ticket as used.
     */
    public function markAsUsed(): void
    {
        $this->update([
            'status' => 'Sudah Digunakan',
            'scanned_at' => now(),
        ]);
    }

    /**
     * Get 1D barcode SVG representation.
     */
    public function getBarcodeSvgAttribute(): string
    {
        $generator = new \Picqer\Barcode\BarcodeGeneratorSVG();
        return $generator->getBarcode(
            $this->ticket_code,
            $generator::TYPE_CODE_128,
            1.8,
            60
        );
    }
}
