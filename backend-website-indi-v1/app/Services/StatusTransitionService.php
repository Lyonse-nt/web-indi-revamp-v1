<?php

namespace App\Services;

use App\Models\StatusHistory;
use Illuminate\Database\Eloquent\Model;

class StatusTransitionService
{
    public function logTransition(Model $model, string $field, $oldValue, $newValue)
    {
        StatusHistory::create([
            'model_type' => get_class($model),
            'model_id' => $model->id,
            'field' => $field,
            'old_value' => $oldValue,
            'new_value' => $newValue,
            'user_id' => auth()->id(),
            'created_at' => now(),
        ]);
    }

    public function getPreviousStatus(Model $model, string $field)
    {
        $history = StatusHistory::where('model_type', get_class($model))
            ->where('model_id', $model->id)
            ->where('field', $field)
            ->orderBy('created_at', 'desc')
            ->first();

        return $history?->old_value;
    }
}
