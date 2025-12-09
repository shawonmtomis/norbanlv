<?php

namespace App\Services\ImportExport;

use App\Models\ImportExport\LcStatusLog;
use App\Models\ImportExport\File;
use App\Models\User;

class ActivityLogService
{
    /**
     * Log file status change.
     */
    public static function logStatusChange(
        File $file, 
        string $oldStatus, 
        string $newStatus, 
        ?string $remarks = null, 
        ?int $userId = null
    ): LcStatusLog {
        return LcStatusLog::create([
            'file_id' => $file->id,
            'status' => $oldStatus,
            'new_status' => $newStatus,
            'remarks' => $remarks,
            'updated_by' => $userId ?? auth()->id() ?? 1,
        ]);
    }

    /**
     * Log general file activity.
     */
    public static function logActivity(
        File $file,
        string $activity,
        string $description,
        ?array $metadata = null,
        ?int $userId = null
    ): LcStatusLog {
        $remarks = $description;
        if ($metadata) {
            $remarks .= ' | Data: ' . json_encode($metadata);
        }

        return LcStatusLog::create([
            'file_id' => $file->id,
            'status' => $file->status,
            'new_status' => $file->status,
            'remarks' => $activity . ' - ' . $remarks,
            'updated_by' => $userId ?? auth()->id() ?? 1,
        ]);
    }

    /**
     * Get activity timeline for a file.
     */
    public static function getActivityTimeline(File $file, int $limit = 50): \Illuminate\Support\Collection
    {
        return $file->statusLogs()
            ->with('updater')
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get()
            ->map(function ($log) {
                return [
                    'id' => $log->id,
                    'type' => $log->status === $log->new_status ? 'activity' : 'status_change',
                    'old_status' => $log->status,
                    'new_status' => $log->new_status,
                    'description' => $log->remarks,
                    'user' => $log->updater?->name ?? 'System',
                    'timestamp' => $log->created_at,
                    'formatted_time' => $log->created_at->format('d M Y, g:i A'),
                    'time_ago' => $log->created_at->diffForHumans(),
                ];
            });
    }

    /**
     * Get status change history for a file.
     */
    public static function getStatusHistory(File $file): \Illuminate\Support\Collection
    {
        return $file->statusLogs()
            ->where('status', '!=', \DB::raw('new_status'))
            ->with('updater')
            ->orderBy('created_at')
            ->get()
            ->map(function ($log) {
                return [
                    'from' => ucwords(str_replace('_', ' ', $log->status)),
                    'to' => ucwords(str_replace('_', ' ', $log->new_status)),
                    'remarks' => $log->remarks,
                    'user' => $log->updater?->name ?? 'System',
                    'timestamp' => $log->created_at,
                    'duration' => null, // Can calculate duration between statuses
                ];
            });
    }

    /**
     * Log Export LC activity.
     */
    public static function logExportLcActivity(File $file, string $action, array $data = []): void
    {
        $description = "Export LC {$action}";
        if (!empty($data['export_lc_no'])) {
            $description .= " - LC No: {$data['export_lc_no']}";
        }
        if (!empty($data['order_value'])) {
            $description .= " - Value: $" . number_format($data['order_value'], 2);
        }

        self::logActivity($file, 'Export LC', $description, $data);
    }

    /**
     * Log BTB LC activity.
     */
    public static function logBtbLcActivity(File $file, string $action, array $data = []): void
    {
        $description = "BTB LC {$action}";
        if (!empty($data['btb_lc_no'])) {
            $description .= " - LC No: {$data['btb_lc_no']}";
        }
        if (!empty($data['supplier'])) {
            $description .= " - Supplier: {$data['supplier']}";
        }

        self::logActivity($file, 'BTB LC', $description, $data);
    }

    /**
     * Log yarn receipt activity.
     */
    public static function logYarnReceiptActivity(File $file, string $action, array $data = []): void
    {
        $description = "Yarn Receipt {$action}";
        if (!empty($data['yarn_received_qty'])) {
            $description .= " - Qty: " . number_format($data['yarn_received_qty'], 3) . " Kgs";
        }
        if (!empty($data['bill_entry_no'])) {
            $description .= " - Bill: {$data['bill_entry_no']}";
        }

        self::logActivity($file, 'Yarn Receipt', $description, $data);
    }

    /**
     * Log export bill activity.
     */
    public static function logExportBillActivity(File $file, string $action, array $data = []): void
    {
        $description = "Export Bill {$action}";
        if (!empty($data['invoice_no'])) {
            $description .= " - Invoice: {$data['invoice_no']}";
        }
        if (!empty($data['invoice_value'])) {
            $description .= " - Value: $" . number_format($data['invoice_value'], 2);
        }
        if (!empty($data['realized_amount'])) {
            $description .= " - Realized: $" . number_format($data['realized_amount'], 2);
        }

        self::logActivity($file, 'Export Bill', $description, $data);
    }

    /**
     * Generate activity summary for reporting.
     */
    public static function getActivitySummary(File $file): array
    {
        $logs = $file->statusLogs()->get();
        
        return [
            'total_activities' => $logs->count(),
            'status_changes' => $logs->where('status', '!=', $logs->pluck('new_status'))->count(),
            'first_activity' => $logs->sortBy('created_at')->first()?->created_at,
            'last_activity' => $logs->sortByDesc('created_at')->first()?->created_at,
            'unique_users' => $logs->pluck('updated_by')->unique()->count(),
            'activities_by_type' => $logs->groupBy(function ($log) {
                if (str_contains($log->remarks, 'Export LC')) return 'Export LC';
                if (str_contains($log->remarks, 'BTB LC')) return 'BTB LC';
                if (str_contains($log->remarks, 'Yarn Receipt')) return 'Yarn Receipt';
                if (str_contains($log->remarks, 'Export Bill')) return 'Export Bill';
                if ($log->status !== $log->new_status) return 'Status Change';
                return 'Other';
            })->map->count(),
        ];
    }
}