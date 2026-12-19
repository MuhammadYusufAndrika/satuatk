<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // [role, email, nama, employee_id, telepon, approval_level, keterangan]
        $accounts = [
            ['Admin',     'admin@gmail.com', 'Administrator ATK',  'EMP-0001', '081200000001', 0, 'Tidak ikut approval (kelola sistem & stok ATK)'],
            ['SM',        'sm@gmail.com',    'Hendra Wijaya',      'EMP-0002', '081200000002', 1, 'L1 - approve nominal Rp 0 s.d. Rp 10.000.000'],
            ['GM',        'gm@gmail.com',    'Ratna Kusumawati',   'EMP-0003', '081200000003', 2, 'L2 - approve nominal di atas Rp 10.000.000'],
            ['Requester', 'user@gmail.com',  'Rina Marlina',       'EMP-0004', '081200000004', 0, 'Pemohon, tidak bisa approve'],
        ];

        $rows = [];

        foreach ($accounts as [$role, $email, $name, $employeeId, $phone, $level, $note]) {
            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name'           => $name,
                    'employee_id'    => $employeeId,
                    'phone'          => $phone,
                    'password'       => Hash::make('password'),
                    'is_active'      => true,
                    'approval_level' => $level,
                ]
            );
            $user->assignRole($role);

            $rows[] = [$role, $email, $name, $note];
        }

        $this->command->info('4 akun bawaan berhasil di-seed:');
        $this->command->table(['Role', 'Email', 'Nama', 'Peran approval'], $rows);
        $this->command->info('  Password semua akun: password');
    }
}
