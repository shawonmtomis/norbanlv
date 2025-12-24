<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionsTableSeeder extends Seeder
{
    public function run(): void
    {
        // Define all modules
        $modules = [
            'users' => 'User Management',
            'roles' => 'Role Management',
            'permissions' => 'Permission Management',
            'factories' => 'Factory Management',
            'locations' => 'Location Management',
            'departments' => 'Department Management',
            'designations' => 'Designation Management',
            'buyers' => 'Buyer Management',
            'brands' => 'Brand Management',
            'depts' => 'Dept Management',
            'classes' => 'Class Management',
            'order_types' => 'Order Type Management',
            'items' => 'Item Management',
            'seasons' => 'Season Management',
            'colors' => 'Color Management',
            'reprint_shipment_modes' => 'Reprint Shipment Mode Management',
            'shipment_modes' => 'Shipment Mode Management',
            'shipout_conditions' => 'Shipout Condition Management',
            'shipment_statuses' => 'Shipment Status Management',
            'payment_rcvc_statuses' => 'Payment Rcvc Status Management',
            // Styling Details modules
            'embellishments' => 'Embellishment Management',
            'zippers' => 'Zipper Management',
            'buttons' => 'Button Management',
            'woven_trims' => 'Woven Trim Management',
            'import_items' => 'Import Item Management',
            'fabric_types' => 'Fabric Type Management',
            'parts' => 'Part Management',
            // Fabrics modules
            'aops' => 'AOP Management',
            'compositions' => 'Composition Management',
            'dye_types' => 'Dye Type Management',
            'fabric_finish_types' => 'Fabric Finish Type Management',
            'fabric_statuses' => 'Fabric Status Management',
            'fabrics_fabric_types' => 'Fabrics Fabric Type Management',
            'sustainabilities' => 'Sustainability Management',
            'wash_info_at_garmentings' => 'Wash Info At Garmenting Management',
            // Price And Purchase modules
            'price_statuses' => 'Price Status Management',
            'short_order_statuses' => 'Short Order Status Management',
            // Yarns modules
            'yarn_mill_names' => 'Yarn Mill Name Management',
            'yarn_statuses' => 'Yarn Status Management',
            'yarn_counts' => 'Yarn Count Management',
            'yarn_types' => 'Yarn Type Management',
            'gsms' => 'GSM Management',
            // Trims modules
            'trim_statuses' => 'Trim Status Management',
            // Sample Status modules
            'base_hanger_statuses' => 'Base Hanger Status Management',
            'first_proto_statuses' => 'First/Proto Status Management',
            'print_embr_soff_statuses' => 'Print/Embr. S/Off Status Management',
            'black_ss_fit_statuses' => 'Black SS/Fit Status Management',
            'test_sample_statuses' => 'Test Sample Status Management',
            'gss_pp_statuses' => 'GSS/PP Status Management',
            'ffp_statuses' => 'FFP Status Management',
            // Productions modules
            'production_file_statuses' => 'Production File Status Management',
            'garment_production_statuses' => 'Garment Production Status Management',
            // Bulk Hanger modules
            'bulk_hanger_statuses' => 'Bulk Hanger Status Management',
            // Accessories modules
            'accessories_items' => 'Accessories Item Management',
            'accessories_units' => 'Accessories Unit Management',
            'accessories_names' => 'Accessories Name Management',
            'suppliers' => 'Supplier Management',
            'assets' => 'Asset Management',
            'asset_types' => 'Asset Type Management',
            'vendors' => 'Vendor Management',
            'maintenance' => 'Maintenance Management',
            'audit' => 'Audit Management',
            'requests' => 'Request Management',
            'depreciation' => 'Depreciation Management',
            'assignments' => 'Asset Assignment Management',
            // Chat modules
            'chat' => 'Chat Management',
            'messages' => 'Message Management',
            // System modules
            'banks' => 'Bank Management',
            'contacts' => 'Contact Management',
            // Other modules
            'delay_summaries' => 'Delay Summary Management',
            // Knit Woven modules
            'knit_yarn_requisitions' => 'Knit Yarn Requisition Management',
            'woven_fabric_requisitions' => 'Woven Fabric Requisition Management',
            // Import Export Statement modules
            'import-export.files' => 'Import Export File Management',
            'import-export.export-lcs' => 'Export LC Management',
            'import-export.btb-lcs' => 'BTB LC Management',
            'import-export.yarn-receipts' => 'Yarn Receipt Management',
            'import-export.export-bills' => 'Export Bill Management',
        ];

        // CRUD operations
        $operations = [
            'create' => 'Create',
            'edit' => 'Edit',
            'approve' => 'Approve',
            'bulk_update' => 'Bulk Update',
            'bulk_delete' => 'Bulk Delete',
            'view' => 'View',
            'delete' => 'Delete',
            'update' => 'Update',
        ];

        // Create permissions for each module
        foreach ($modules as $moduleKey => $moduleName) {
            foreach ($operations as $operationKey => $operationName) {
                Permission::updateOrCreate(
                    ['name' => "{$moduleKey}.{$operationKey}"],
                    [
                        'name' => "{$moduleKey}.{$operationKey}",
                        'description' => "{$operationName} {$moduleName}",
                    ]
                );
            }
        }

        // Additional special permissions
        $specialPermissions = [
            ['name' => 'dashboard.view', 'description' => 'View Dashboard'],
            ['name' => 'reports.view', 'description' => 'View Reports'],
            ['name' => 'settings.manage', 'description' => 'Manage Settings'],
            ['name' => 'users.assign_roles', 'description' => 'Assign Roles to Users'],
            
            // Import Export special permissions
            ['name' => 'import-export.files.export', 'description' => 'Export File Summary'],
            ['name' => 'import-export.files.summary', 'description' => 'View File Summary Dashboard'],
            ['name' => 'import-export.files.sync', 'description' => 'Sync Files from ERP'],
            ['name' => 'import-export.files.status_update', 'description' => 'Update File Status'],
            ['name' => 'import-export.files.reports', 'description' => 'Generate File Reports'],
            
            // Export LC special permissions
            ['name' => 'import-export.export-lcs.auto_calculate', 'description' => 'Auto Calculate Yarn Requirements'],
            ['name' => 'import-export.export-lcs.sync', 'description' => 'Sync Export LC from ERP'],
            
            // BTB LC special permissions
            ['name' => 'import-export.btb-lcs.status_update', 'description' => 'Update BTB LC Status'],
            ['name' => 'import-export.btb-lcs.sync', 'description' => 'Sync BTB LC from ERP'],
            
            // Yarn Receipt special permissions
            ['name' => 'import-export.yarn-receipts.sync', 'description' => 'Sync Yarn Receipts from ERP'],
            ['name' => 'import-export.yarn-receipts.bulk_update', 'description' => 'Bulk Update Yarn Receipts'],
            
            // Export Bill special permissions
            ['name' => 'import-export.export-bills.sync', 'description' => 'Sync Export Bills from ERP'],
            ['name' => 'import-export.export-bills.realization', 'description' => 'Manage Realization'],
            ['name' => 'import-export.export-bills.bulk_update', 'description' => 'Bulk Update Export Bills'],
            
            // Import Export reports and analytics
            ['name' => 'import-export.reports.buyer_summary', 'description' => 'View Buyer-wise Summary Report'],
            ['name' => 'import-export.reports.bank_summary', 'description' => 'View Bank-wise Summary Report'],
            ['name' => 'import-export.reports.pending_yarn', 'description' => 'View Pending Yarn Report'],
            ['name' => 'import-export.reports.pending_realization', 'description' => 'View Pending Realization Report'],
            ['name' => 'import-export.reports.export_analytics', 'description' => 'View Export Analytics'],
            ['name' => 'import-export.analytics.dashboard', 'description' => 'View Import Export Analytics Dashboard'],
        ];

        foreach ($specialPermissions as $permission) {
            Permission::updateOrCreate(
                ['name' => $permission['name']],
                $permission
            );
        }
    }
}
