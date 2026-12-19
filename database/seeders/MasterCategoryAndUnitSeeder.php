<?php

namespace Database\Seeders;

use App\Models\MasterCategory;
use App\Models\MasterUnit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MasterCategoryAndUnitSeeder extends Seeder
{
    public function run(): void
    {
        // Kode kategori wajib sinkron dengan ItemSeeder.
        $categories = [
            'ALAT_TULIS'   => 'Alat Tulis',
            'KERTAS'       => 'Kertas & Formulir',
            'TONER'        => 'Toner & Tinta Printer',
            'PERLENGKAPAN' => 'Perlengkapan Kantor',
            'KOMPUTER'     => 'Perlengkapan Komputer',
            'ARSIP'        => 'Arsip & Penyimpanan',
            'PRESENTASI'   => 'Presentasi & Papan Tulis',
        ];

        foreach ($categories as $code => $name) {
            MasterCategory::firstOrCreate(
                ['code' => $code],
                ['uuid' => (string) Str::uuid(), 'name' => $name, 'is_active' => true]
            );
        }

        // Kode satuan wajib sinkron dengan ItemSeeder.
        $units = [
            'PCS'  => 'Pcs',
            'PACK' => 'Pack',
            'BOX'  => 'Box',
            'ROLL' => 'Roll',
            'SET'  => 'Set',
            'RIM'  => 'Rim',
            'PKT'  => 'Paket',
            'BTL'  => 'Botol',
            'LSN'  => 'Lusin',
        ];

        foreach ($units as $code => $name) {
            MasterUnit::firstOrCreate(
                ['code' => $code],
                ['uuid' => (string) Str::uuid(), 'name' => $name, 'is_active' => true]
            );
        }
    }
}
