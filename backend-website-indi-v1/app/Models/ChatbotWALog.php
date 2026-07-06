<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class ChatbotWALog extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'chatbot_wa_logs';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'phone_number',
        'message',
        'response',
        'status',
    ];

    /**
     * Scope a query to filter by status.
     */
    public function scopeStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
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
     * Scope a query to search logs by phone number, message, or response.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (empty($term)) {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $q->where('phone_number', 'like', "%{$term}%")
              ->orWhere('message', 'like', "%{$term}%")
              ->orWhere('response', 'like', "%{$term}%");
        });
    }
}
