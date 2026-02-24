<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissionsList = [
            ['name' => 'View Dashboard', 'slug' => 'dashboard.view'],
            
            ['name' => 'View Students', 'slug' => 'student.view'],
            ['name' => 'Create Student', 'slug' => 'student.create'],
            ['name' => 'Edit Student', 'slug' => 'student.edit'],
            ['name' => 'Delete Student', 'slug' => 'student.delete'],
            
            ['name' => 'View Nilai', 'slug' => 'nilai.view'],
            ['name' => 'Create Nilai', 'slug' => 'nilai.create'],
            ['name' => 'Edit Nilai', 'slug' => 'nilai.edit'],
            ['name' => 'Delete Nilai', 'slug' => 'nilai.delete'],
            ['name' => 'View Matrix Nilai', 'slug' => 'nilai.matrix'],
            ['name' => 'View Report Card', 'slug' => 'nilai.report'],
            
            ['name' => 'View Users', 'slug' => 'user.view'],
            ['name' => 'Create User', 'slug' => 'user.create'],
            ['name' => 'Edit User', 'slug' => 'user.edit'],
            ['name' => 'Delete User', 'slug' => 'user.delete'],
            
            ['name' => 'View Rombel', 'slug' => 'rombel.view'],
            ['name' => 'Create Rombel', 'slug' => 'rombel.create'],
            ['name' => 'Edit Rombel', 'slug' => 'rombel.edit'],
            ['name' => 'Delete Rombel', 'slug' => 'rombel.delete'],
            
            ['name' => 'View Settings', 'slug' => 'settings.view'],
            ['name' => 'Update Settings', 'slug' => 'settings.update'],
            ['name' => 'Manage Permissions', 'slug' => 'permissions.manage'],
        ];

        foreach ($permissionsList as $p) {
            \App\Models\Permission::updateOrCreate(['slug' => $p['slug']], $p);
        }

        // Define Role Mappings
        $adminPermissions = \App\Models\Permission::all()->pluck('id');
        
        $guruPermissions = \App\Models\Permission::whereIn('slug', [
            'dashboard.view', 'student.view', 'nilai.view', 'nilai.create', 
            'nilai.edit', 'nilai.delete', 'nilai.matrix', 'nilai.report', 'rombel.view'
        ])->pluck('id');

        $kepsekPermissions = \App\Models\Permission::whereIn('slug', [
            'dashboard.view', 'student.view', 'nilai.view', 'nilai.matrix', 'nilai.report', 'rombel.view'
        ])->pluck('id');

        $kurikulumPermissions = \App\Models\Permission::whereIn('slug', [
            'dashboard.view', 'student.view', 'nilai.view', 'nilai.matrix', 'nilai.report', 
            'rombel.view', 'rombel.create', 'rombel.edit', 'rombel.delete'
        ])->pluck('id');

        $siswaPermissions = \App\Models\Permission::whereIn('slug', [
            'dashboard.view', 'nilai.report'
        ])->pluck('id');

        // Clear existing mappings
        \Illuminate\Support\Facades\DB::table('permission_role')->delete();

        // Assign Mappings
        $this->assignToRole('admin', $adminPermissions);
        $this->assignToRole('guru', $guruPermissions);
        $this->assignToRole('kepsek', $kepsekPermissions);
        $this->assignToRole('kurikulum', $kurikulumPermissions);
        $this->assignToRole('siswa', $siswaPermissions);
    }

    private function assignToRole($roleName, $permissionIds)
    {
        $data = [];
        foreach ($permissionIds as $id) {
            $data[] = [
                'permission_id' => $id,
                'role_name' => $roleName,
            ];
        }
        if (!empty($data)) {
            \Illuminate\Support\Facades\DB::table('permission_role')->insert($data);
        }
    }
}
