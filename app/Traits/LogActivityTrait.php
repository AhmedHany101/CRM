<?php

namespace App\Traits;

use App\Models\ErrorLog;
use App\Models\LogActivitie;
use Illuminate\Support\Facades\Auth;
use App\Models\LogActivity; // Adjust the import according to your namespace

trait LogActivityTrait
{
    public function logActivity(
        string $entityType,
        int $entityId,
        string $activityType,
        ?array $dataBefore = null,
        ?array $dataAfter = null,
        ?string $editReason = null
    ): void {
        try {
            LogActivitie::create([
                'entity_type' => $entityType,
                'entity_id' => $entityId,
                'user_id' => Auth::id(),
                'activity_type' => $activityType,
                'data_before' => $dataBefore ? json_encode($dataBefore, JSON_UNESCAPED_UNICODE) : null, // Ensure proper encoding
                'data_after' => $dataAfter ? json_encode($dataAfter, JSON_UNESCAPED_UNICODE) : null,
                'activity_timestamp' => now(),
                'edit_reason' => $editReason,
            ]);
        } catch (\Exception $e) {
            // Log the error to your error log
            ErrorLog::create([
                'message' => $e->getMessage(),
                'stack_trace' => $e->getTraceAsString(),
            ]);
            // Consider how you want to handle this error. You might want to log it or notify someone.
            // Remove return statement if this function is void.
        }
    }
}