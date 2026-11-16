<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'name', 'description', 'target_amount', 'target_date', 'category',
    ];

    protected function casts(): array
    {
        return ['target_date' => 'date', 'target_amount' => 'integer'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function getBalanceAttribute(): int
    {
        if (array_key_exists('deposits_total', $this->attributes) || array_key_exists('withdrawals_total', $this->attributes)) {
            return (int) ($this->deposits_total ?? 0) - (int) ($this->withdrawals_total ?? 0);
        }

        $deposits = $this->transactions()->where('type', 'deposit')->sum('amount');
        $withdrawals = $this->transactions()->where('type', 'withdrawal')->sum('amount');

        return (int) $deposits - (int) $withdrawals;
    }

    public function getProgressAttribute(): float
    {
        if ($this->target_amount <= 0) return 0;
        return min(100, max(0, ($this->balance / $this->target_amount) * 100));
    }

    public function getRemainingAttribute(): int
    {
        return max(0, (int) $this->target_amount - $this->balance);
    }

    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }
}
