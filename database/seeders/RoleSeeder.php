<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // Tenders
            'tenders.create', 'tenders.edit', 'tenders.delete', 'tenders.publish', 'tenders.view',
            // Applications
            'applications.view_all', 'applications.manage', 'applications.submit', 'applications.approve',
            // Documents
            'documents.verify', 'documents.download',
            // Evaluations
            'evaluations.create', 'evaluations.view_all',
            // Reports
            'reports.view',
            // Users
            'users.manage',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        // Super Admin
        $admin = Role::firstOrCreate(['name' => 'super_admin']);
        $admin->syncPermissions(Permission::all());

        // Procurement Officer
        $officer = Role::firstOrCreate(['name' => 'procurement_officer']);
        $officer->syncPermissions([
            'tenders.create', 'tenders.edit', 'tenders.publish', 'tenders.view',
            'applications.view_all', 'applications.manage',
            'documents.verify', 'documents.download',
            'evaluations.view_all',
            'reports.view',
        ]);

        // Evaluator
        $evaluator = Role::firstOrCreate(['name' => 'evaluator']);
        $evaluator->syncPermissions([
            'tenders.view',
            'applications.view_all',
            'documents.download',
            'evaluations.create', 'evaluations.view_all',
        ]);

        // Supplier
        $supplier = Role::firstOrCreate(['name' => 'supplier']);
        $supplier->syncPermissions([
            'tenders.view',
            'applications.submit',
            'documents.download',
        ]);
    }
}
