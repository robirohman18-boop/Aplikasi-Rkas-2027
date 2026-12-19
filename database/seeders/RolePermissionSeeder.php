<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'dashboard' => ['dashboard.view' => 'Lihat dashboard'],
            'perencanaan' => ['planning.view' => 'Lihat perencanaan', 'planning.manage' => 'Kelola perencanaan'],
            'penganggaran' => [
                'budget.view' => 'Lihat anggaran', 'budget.manage' => 'Kelola anggaran',
                'budget.review' => 'Periksa anggaran (bendahara)', 'budget.approve' => 'Sahkan anggaran (kepala sekolah)',
            ],
            'pelaksanaan' => [
                'realization.view' => 'Lihat realisasi', 'realization.manage' => 'Kelola realisasi & transaksi',
                'realization.override' => 'Setujui realisasi melebihi pagu',
            ],
            'pelaporan' => ['report.view' => 'Lihat laporan', 'report.export' => 'Cetak & export laporan'],
            'master' => ['master.view' => 'Lihat data master', 'master.manage' => 'Kelola data master'],
            'pengguna' => ['user.manage' => 'Kelola pengguna & hak akses'],
            'pengaturan' => ['setting.manage' => 'Kelola pengaturan aplikasi', 'audit.view' => 'Lihat audit log'],
        ];

        foreach ($permissions as $group => $items) {
            foreach ($items as $slug => $name) {
                Permission::updateOrCreate(['slug' => $slug], ['name' => $name, 'group' => $group]);
            }
        }

        $viewAll = ['dashboard.view', 'planning.view', 'budget.view', 'realization.view', 'report.view', 'master.view'];

        $roles = [
            'administrator' => ['Administrator', 'Akses penuh aplikasi', Permission::pluck('slug')->all()],
            'kepala-sekolah' => ['Kepala Sekolah', 'Pengesahan anggaran', [...$viewAll, 'budget.approve', 'realization.override', 'report.export', 'audit.view']],
            'bendahara' => ['Bendahara', 'Pemeriksaan & pelaksanaan anggaran', [...$viewAll, 'budget.review', 'realization.manage', 'report.export', 'master.manage']],
            'operator' => ['Operator', 'Input data sekolah', [...$viewAll, 'master.manage', 'realization.manage']],
            'tim-perencana' => ['Tim Perencana', 'Penyusunan RKAS', [...$viewAll, 'planning.manage', 'budget.manage', 'report.export']],
            'auditor' => ['Auditor', 'Hanya baca & audit', [...$viewAll, 'audit.view', 'report.export']],
        ];

        foreach ($roles as $slug => [$name, $desc, $perms]) {
            $role = Role::updateOrCreate(['slug' => $slug], ['name' => $name, 'description' => $desc]);
            $role->permissions()->sync(Permission::whereIn('slug', $perms)->pluck('id'));
        }
    }
}
