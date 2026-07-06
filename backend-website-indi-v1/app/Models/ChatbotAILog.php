<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class ChatbotAILog extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'chatbot_ai_logs';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'user_identifier',
        'query',
        'response',
        'metadata',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'metadata' => 'array',
        ];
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
     * Scope a query to search logs by user identifier, query, or response.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (empty($term)) {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $q->where('user_identifier', 'like', "%{$term}%")
              ->orWhere('query', 'like', "%{$term}%")
              ->orWhere('response', 'like', "%{$term}%");
        });
    }
}
