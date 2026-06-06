<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wahana extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'image',
        'quota',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * Get all transactions for this wahana.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Hitung sisa kuota untuk tanggal tertentu.
     */
    public function remainingQuota(string $date): int
    {
        $ticketsSold = $this->transactions()
            ->where('visit_date', $date)
            ->sum('quantity');

        return max(0, $this->quota - $ticketsSold);
    }

    /**
     * Route model binding menggunakan slug.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
