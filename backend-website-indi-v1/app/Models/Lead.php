<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lead extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'message',
        'status',
        'component_status',
    ];

    /**
     * Scope a query to filter by status.
     */
    public function scopeStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to search leads by name, email, or phone.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (empty($term)) {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
              ->orWhere('email', 'like', "%{$term}%")
              ->orWhere('phone', 'like', "%{$term}%");
        });
    }

    /**
     * Scope a query to filter by date range.
     */
    public function scopeDateRange(Builder $query, ?string $startDate, ?string $endDate): Builder
    {
        if (!empty($startDate) && !empty($endDate)) {
            return $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        if (!empty($startDate)) {
            return $query->where('created_at', '>=', $startDate);
        }

        if (!empty($endDate)) {
            return $query->where('created_at', '<=', $endDate);
        }

        return $query;
    }

    /**
     * Get all status history for this lead.
     */
    public function statusHistory(): HasMany
    {
        return $this->hasMany(StatusHistory::class, 'model_id')
                    ->where('model_type', self::class)
                    ->orderBy('created_at', 'desc');
    }
}
