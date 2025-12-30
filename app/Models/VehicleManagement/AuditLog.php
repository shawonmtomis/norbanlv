<?php

namespace App\Models\VehicleManagement;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class AuditLog extends Model
{
    protected $fillable = [
        'model_type',
        'model_id',
        'action',
        'old_data',
        'new_data',
        'field_changes',
        'user_id',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'old_data' => 'array',
        'new_data' => 'array',
        'created_at' => 'datetime',
    ];

    public $timestamps = false; // Only created_at

    /**
     * Get the user who performed the action
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the related model
     */
    public function model()
    {
        $modelClass = "App\\Models\\VehicleManagement\\{$this->model_type}";
        if (class_exists($modelClass)) {
            return $modelClass::find($this->model_id);
        }
        return null;
    }

    /**
     * Log an action
     */
    public static function logAction($model, $action, $oldData = null, $newData = null, $userId = null)
    {
        $modelType = class_basename($model);
        $userId = $userId ?: auth()->id();

        return self::create([
            'model_type' => $modelType,
            'model_id' => $model->id,
            'action' => $action,
            'old_data' => $oldData,
            'new_data' => $newData,
            'field_changes' => self::getFieldChanges($oldData, $newData),
            'user_id' => $userId,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    /**
     * Get field changes summary
     */
    private static function getFieldChanges($oldData, $newData)
    {
        if (!$oldData || !$newData) {
            return null;
        }

        $changes = [];
        foreach ($newData as $field => $newValue) {
            if (isset($oldData[$field]) && $oldData[$field] != $newValue) {
                $changes[] = $field;
            }
        }

        return implode(',', $changes);
    }

    /**
     * Get recent activities
     */
    public static function recent($limit = 50)
    {
        return self::with('user')
                   ->orderBy('created_at', 'desc')
                   ->limit($limit)
                   ->get();
    }

    /**
     * Get activities for a specific model
     */
    public static function forModel($modelType, $modelId)
    {
        return self::with('user')
                   ->where('model_type', $modelType)
                   ->where('model_id', $modelId)
                   ->orderBy('created_at', 'desc')
                   ->get();
    }
}