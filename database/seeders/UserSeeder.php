<?php

namespace Database\Seeders;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Jalankan seeder pengguna.
     */
    public function run(): void
    {
        // (Opsional) System Admin global – gunakan tenant pertama aktif sebagai penempatan
        $anyActiveTenant = Tenant::where('is_active', true)->first();
        if ($anyActiveTenant) {
            User::firstOrCreate(
                ['email' => 'admin@lenbee.local'],
                [
                    'tenant_id' => $anyActiveTenant->id,
                    'name' => 'System Admin',
                    'password' => Hash::make('password'), // ganti di production
                    'role' => 'system_admin',
                    'email_verified_at' => now(),
                ]
            );
        }

        // Buat user per-tenant
        $tenants = Tenant::where('is_active', true)->get();

        foreach ($tenants as $tenant) {
            // -------- Owner --------
            User::firstOrCreate(
                ['email' => "owner@{$tenant->domain}"],
                [
                    'tenant_id' => $tenant->id,
                    'name' => "Owner {$tenant->name}",
                    'password' => Hash::make('password'),
                    'role' => 'owner',
                    'email_verified_at' => now(),
                ]
            );

            // -------- Teacher default (minimal 1) --------
            $teacher = User::firstOrCreate(
                ['email' => "teacher@{$tenant->domain}"],
                [
                    'tenant_id' => $tenant->id,
                    'name' => "Default Teacher - {$tenant->name}",
                    'password' => Hash::make('password'),
                    'role' => 'teacher',
                    'email_verified_at' => now(),
                ]
            );

            // (Opsional) Tambah beberapa teacher lain untuk variasi
            User::firstOrCreate(
                ['email' => "teacher2@{$tenant->domain}"],
                [
                    'tenant_id' => $tenant->id,
                    'name' => "Teacher 2 - {$tenant->name}",
                    'password' => Hash::make('password'),
                    'role' => 'teacher',
                    'email_verified_at' => now(),
                ]
            );
            User::firstOrCreate(
                ['email' => "teacher3@{$tenant->domain}"],
                [
                    'tenant_id' => $tenant->id,
                    'name' => "Teacher 3 - {$tenant->name}",
                    'password' => Hash::make('password'),
                    'role' => 'teacher',
                    'email_verified_at' => now(),
                ]
            );

            // -------- Parents --------
            $parents = [];
            for ($i = 1; $i <= 4; $i++) {
                $parents[] = User::firstOrCreate(
                    ['email' => "parent{$i}@{$tenant->domain}"],
                    [
                        'tenant_id' => $tenant->id,
                        'name' => "Parent {$i} - {$tenant->name}",
                        'password' => Hash::make('password'),
                        'role' => 'parent',
                        'email_verified_at' => now(),
                    ]
                );
            }

            // -------- Students (sebagian di-link ke parent) --------
            for ($i = 1; $i <= 12; $i++) {
                $parentId = null;
                if ($i <= count($parents) * 2) { // 2 anak per parent pertama-pertama
                    $parentIndex = intdiv($i - 1, 2); // 0..3
                    $parentId = $parents[$parentIndex]->id ?? null;
                }

                User::firstOrCreate(
                    ['email' => "student{$i}@{$tenant->domain}"],
                    [
                        'tenant_id' => $tenant->id,
                        'parent_id' => $parentId,
                        'name' => "Student {$i} - {$tenant->name}",
                        'password' => Hash::make('password'),
                        'role' => 'student',
                        'email_verified_at' => now(),
                    ]
                );
            }
        }
    }
}
