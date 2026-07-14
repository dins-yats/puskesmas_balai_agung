<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Cluster;
use App\Models\Division;
use App\Models\SpmTarget;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ROLES
        foreach (['admin', 'promkes', 'staff', 'kepala'] as $role) {
            Role::create(['name' => $role]);
        }

        // CLUSTERS & DIVISIONS
        // Sesuaikan dengan struktur Puskesmas Balai Agung yang sebenarnya!
        $data = [
            ['name' => 'Cluster Pelayanan Dasar', 'code' => 'CLU-01', 'divisions' => [
                ['name' => 'Poli Umum',   'code' => 'DIV-01', 'target' => 150],
                ['name' => 'Poli Gigi',   'code' => 'DIV-02', 'target' => 80],
                ['name' => 'Poli KIA',    'code' => 'DIV-03', 'target' => 100],
            ]],
            ['name' => 'Cluster Kesehatan Ibu & Anak', 'code' => 'CLU-02', 'divisions' => [
                ['name' => 'Imunisasi',   'code' => 'DIV-04', 'target' => 120],
                ['name' => 'Gizi',        'code' => 'DIV-05', 'target' => 90],
            ]],
            ['name' => 'Cluster Pencegahan & Pengendalian Penyakit', 'code' => 'CLU-03', 'divisions' => [
                ['name' => 'P2M',         'code' => 'DIV-06', 'target' => 70],
                ['name' => 'Surveilans',  'code' => 'DIV-07', 'target' => 60],
            ]],
            ['name' => 'Cluster Kesehatan Lingkungan', 'code' => 'CLU-04', 'divisions' => [
                ['name' => 'Kesling',     'code' => 'DIV-08', 'target' => 80],
                ['name' => 'Promkes',     'code' => 'DIV-09', 'target' => 75],
            ]],
            ['name' => 'Cluster Penunjang', 'code' => 'CLU-05', 'divisions' => [
                ['name' => 'Laboratorium','code' => 'DIV-10', 'target' => 100],
                ['name' => 'Farmasi',     'code' => 'DIV-11', 'target' => 200],
                ['name' => 'Administrasi','code' => 'DIV-12', 'target' => 50],
            ]],
        ];

        foreach ($data as $clusterItem) {
            $cluster = Cluster::create([
                'name' => $clusterItem['name'],
                'code' => $clusterItem['code'],
            ]);
            foreach ($clusterItem['divisions'] as $div) {
                $division = Division::create([
                    'cluster_id' => $cluster->id,
                    'name' => $div['name'],
                    'code' => $div['code'],
                ]);
                SpmTarget::create([
                    'division_id'    => $division->id,
                    'year'           => 2026,
                    'monthly_target' => $div['target'],
                    'yearly_target'  => $div['target'] * 12,
                    'description'    => 'Target SPM ' . $div['name'] . ' 2026 (placeholder - sesuaikan dengan Permenkes)',
                ]);
            }
        }

        // DEFAULT USERS
        $admin = User::create([
            'name'     => 'Administrator',
            'email'    => 'admin@puskesmasbalaiagung.go.id',
            'password' => Hash::make('password123'),
        ]);
        $admin->assignRole('admin');

        $kepala = User::create([
            'name'     => 'Kepala Puskesmas',
            'email'    => 'kepala@puskesmasbalaiagung.go.id',
            'password' => Hash::make('password123'),
        ]);
        $kepala->assignRole('kepala');

        $promkes = User::create([
            'name'        => 'Staff Promkes',
            'email'       => 'promkes@puskesmasbalaiagung.go.id',
            'password'    => Hash::make('password123'),
            'division_id' => Division::where('code', 'DIV-09')->first()->id,
        ]);
        $promkes->assignRole('promkes');

        $staff = User::create([
            'name'        => 'Staff Poli Umum',
            'email'       => 'poliumumm@puskesmasbalaiagung.go.id',
            'password'    => Hash::make('password123'),
            'division_id' => Division::where('code', 'DIV-01')->first()->id,
        ]);
        $staff->assignRole('staff');

        $this->command->info('');
        $this->command->info('✅ Seeder selesai!');
        $this->command->info('----------------------------');
        $this->command->info('Admin   : admin@puskesmasbalaiagung.go.id / password123');
        $this->command->info('Kepala  : kepala@puskesmasbalaiagung.go.id / password123');
        $this->command->info('Promkes : promkes@puskesmasbalaiagung.go.id / password123');
        $this->command->info('Staff   : poliumumm@puskesmasbalaiagung.go.id / password123');
    }
}
