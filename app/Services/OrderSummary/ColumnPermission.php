<?php

namespace App\Services\OrderSummary;

use Illuminate\Support\Facades\DB;

class ColumnPermission
{
    public function mapForRole(int $roleId): array
    {
        $rows = DB::table('field_permissions')
            ->where('role_id', $roleId)
            ->get(['column_name','can_view','can_edit']);

        $map = [];
        foreach ($rows as $r) {
            $map[$r->column_name] = [
                'can_view' => (bool)$r->can_view,
                'can_edit' => (bool)$r->can_edit,
            ];
        }
        return $map;
    }
}
