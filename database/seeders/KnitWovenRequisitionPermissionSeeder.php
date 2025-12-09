<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class KnitWovenRequisitionPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            [
                'name' => 'knit-woven-requisitions.view',
                'description' => 'Can view knit and woven requisitions list',
            ],
            [
                'name' => 'knit-woven-requisitions.create',
                'description' => 'Can create new knit and woven requisitions',
            ],
            [
                'name' => 'knit-woven-requisitions.edit',
                'description' => 'Can edit existing knit and woven requisitions (inline or page)',
            ],
            [
                'name' => 'knit-woven-requisitions.bulk-edit',
                'description' => 'Can perform bulk edit operations on requisitions',
            ],
            [
                'name' => 'knit-woven-requisitions.delete',
                'description' => 'Can delete knit and woven requisitions',
            ],
            [
                'name' => 'knit-woven-requisitions.bulk-copy',
                'description' => 'Can perform bulk copy operations',
            ],
            [
                'name' => 'knit-woven-requisitions.bulk-delete',
                'description' => 'Can perform bulk delete operations',
            ],
            [
                'name' => 'knit-woven-requisitions.finalize',
                'description' => 'Can finalize pivot snapshot for knit & woven requisitions',
            ],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['name' => $permission['name']],
                $permission
            );
        }

        $this->command->info('Knit/Woven Requisition permissions created successfully!');
    }
}
