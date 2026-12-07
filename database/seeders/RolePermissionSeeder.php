<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $perms = [
            'users' => ['view', 'create', 'update', 'delete', 'suspend'],
            'roles' => ['manage'],
            'courses' => ['view', 'create', 'update', 'delete', 'publish'],
            'enrollments' => ['view', 'manage'],
            'assignments' => ['grade'],
            'certificates' => ['issue', 'revoke'],
            'payments' => ['view', 'refund'],
            'content' => ['moderate', 'publish_news', 'manage_pages'],
            'ai' => ['manage_models', 'manage_keys', 'view_logs'],
            'reports' => ['view'],
            'audit' => ['view'],
            'settings' => ['manage'],
        ];
        $now = now();
        $ids = [];
        foreach ($perms as $group => $actions) {
            foreach ($actions as $a) {
                $name = "$group.$a";
                DB::table('permissions')->updateOrInsert(['name' => $name],
                    ['group' => $group, 'label' => ucfirst($a).' '.$group, 'created_at' => $now, 'updated_at' => $now]);
                $ids[$name] = DB::table('permissions')->where('name', $name)->value('id');
            }
        }
        $roles = [
            'super_admin' => ['Super Admin', array_keys($ids)],
            'admin' => ['Admin', array_filter(array_keys($ids), fn ($n) => !str_starts_with($n, 'roles.') && !str_starts_with($n, 'settings.'))],
            'instructor' => ['Instructor', ['courses.view', 'courses.create', 'courses.update', 'assignments.grade', 'enrollments.view']],
            'student' => ['Student', ['courses.view']],
            'member' => ['Community Member', []],
            'expert' => ['Expert', []],
        ];
        foreach ($roles as $name => [$label, $granted]) {
            DB::table('roles')->updateOrInsert(['name' => $name],
                ['label' => $label, 'is_system' => true, 'created_at' => $now, 'updated_at' => $now]);
            $rid = DB::table('roles')->where('name', $name)->value('id');
            foreach ($granted as $p) {
                DB::table('permission_role')->updateOrInsert(['role_id' => $rid, 'permission_id' => $ids[$p]]);
            }
        }
    }
}
