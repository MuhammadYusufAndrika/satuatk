<?php

namespace Database\Seeders;

use App\Models\InventoryStock;
use App\Models\InventoryTransaction;
use App\Models\MasterCategory;
use App\Models\MasterItem;
use App\Models\MasterLocation;
use App\Models\MasterUnit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $location = MasterLocation::where('code', 'GDG-UTAMA')->firstOrFail();
        $admin    = User::whereHas('roles', fn($q) => $q->where('name', 'Admin'))->first();

        $cat  = fn(string $code) => MasterCategory::where('code', $code)->value('id');
        $unit = fn(string $code) => MasterUnit::where('code', $code)->value('id');

        // Format: [kode, nama, merek, kategori, satuan, harga, min_stock, max_stock, deskripsi, stok_awal]
        // Beberapa barang sengaja dibuat di bawah / sama dengan min_stock (dan satu kosong)
        // supaya peringatan stok menipis di dashboard terisi.
        $items = [

            // ── Alat Tulis ────────────────────────────────────────────────────
            ['ATK-001', 'Pulpen Ballpoint Hitam',      'Pilot',         'ALAT_TULIS', 'PCS',   3_500, 20, 100, 'Pulpen tinta hitam 0.7mm',                50],
            ['ATK-002', 'Pulpen Ballpoint Merah',      'Snowman',       'ALAT_TULIS', 'PCS',   3_000, 10,  50, 'Pulpen tinta merah 0.7mm',                30],
            ['ATK-003', 'Pensil 2B',                   'Faber-Castell', 'ALAT_TULIS', 'PCS',   2_500, 10,  50, 'Pensil kayu 2B untuk menulis',            24],
            ['ATK-004', 'Spidol Whiteboard Hitam',     'Snowman',       'ALAT_TULIS', 'PCS',   8_000,  5,  30, 'Spidol whiteboard tinta hitam',           15],
            ['ATK-005', 'Spidol Permanent Hitam',      'Artline',       'ALAT_TULIS', 'PCS',   6_500,  5,  30, 'Spidol permanent warna hitam',            20],
            ['ATK-006', 'Highlighter Kuning',          'Joyko',         'ALAT_TULIS', 'PCS',   4_000, 10,  40, 'Stabilo / highlighter warna kuning',      24],
            ['ATK-007', 'Penghapus Pensil',            'Faber-Castell', 'ALAT_TULIS', 'PCS',   2_000, 10,  50, 'Penghapus karet putih',                   36],
            ['ATK-008', 'Penggaris Plastik 30 cm',     'Joyko',         'ALAT_TULIS', 'PCS',   5_000,  5,  20, 'Penggaris plastik 30cm',                  12],
            ['ATK-009', 'Gunting Besar',               'Kangaro',       'ALAT_TULIS', 'PCS',  15_000,  5,  15, 'Gunting kertas ukuran besar',              8],
            ['ATK-010', 'Cutter Besar',                'NT',            'ALAT_TULIS', 'PCS',   8_500,  5,  20, 'Cutter kertas L-300',                     10],
            ['ATK-011', 'Stapler Sedang',              'Max',           'ALAT_TULIS', 'PCS',  35_000,  3,  10, 'Stapler ukuran sedang HD-10',              2],
            ['ATK-012', 'Isi Staples No.10',           'Max',           'ALAT_TULIS', 'BOX',   5_000,  5,  20, 'Refill staples no.10 isi 1000',           10],
            ['ATK-013', 'Lem Stick',                   'UHU',           'ALAT_TULIS', 'PCS',   8_000,  5,  25, 'Lem stik 21gr',                           12],
            ['ATK-014', 'Double Tape 1 inch',          'Kenko',         'ALAT_TULIS', 'PCS',   7_500,  5,  20, 'Double tape 1 inch x 10m',                10],
            ['ATK-015', 'Selotip Bening 1 inch',       'Kenko',         'ALAT_TULIS', 'PCS',   4_500, 10,  30, 'Selotip bening 1" x 36m',                 15],
            ['ATK-016', 'Binder Clip 25mm',            'Joyko',         'ALAT_TULIS', 'BOX',   6_000,  5,  20, 'Binder clip 25mm isi 12 buah',            10],
            ['ATK-017', 'Paper Clip Kecil',            'Deli',          'ALAT_TULIS', 'BOX',   3_500,  5,  20, 'Paper clip logam kecil isi 100',          15],
            ['ATK-018', 'Correction Tape',             'Kenko',         'ALAT_TULIS', 'PCS',   9_000,  5,  20, 'Tipe-x pita putih 5mm x 8m',              12],
            ['ATK-019', 'Correction Fluid',            'Kenko',         'ALAT_TULIS', 'PCS',   5_000,  5,  20, 'Tipe-x cair putih 7ml',                   10],
            ['ATK-020', 'Sticky Note 75x75mm',         '3M',            'ALAT_TULIS', 'PKT',  12_000,  5,  20, 'Sticky note kuning 75x75mm isi 4 pad',     8],
            ['ATK-021', 'Amplop Putih A4',             'Sinar Dunia',   'ALAT_TULIS', 'BOX',  25_000,  3,  10, 'Amplop putih ukuran A4 isi 50',            5],
            ['ATK-022', 'Map Snelhecter Plastik',      'Bantex',        'ALAT_TULIS', 'PCS',   5_500, 10,  40, 'Map plastik dengan klip snelhecter',      20],
            ['ATK-023', 'Ordner A4 Hitam',             'Bantex',        'ALAT_TULIS', 'PCS',  28_000,  3,  15, 'Ordner A4 lebar 8cm warna hitam',          8],
            ['ATK-024', 'Butterfly Clip',              'Deli',          'ALAT_TULIS', 'BOX',   8_000,  3,  15, 'Penjepit kupu-kupu isi 50',                6],
            ['ATK-025', 'Pulpen Gel Hitam 0.5mm',      'Pilot',         'ALAT_TULIS', 'PCS',   6_000, 10,  60, 'Pulpen gel tinta hitam 0.5mm',            30],
            ['ATK-026', 'Pensil Mekanik 0.5mm',        'Faber-Castell', 'ALAT_TULIS', 'PCS',  12_000,  5,  25, 'Pensil mekanik 0.5mm',                    10],
            ['ATK-027', 'Isi Pensil Mekanik 0.5mm',    'Pentel',        'ALAT_TULIS', 'BOX',   8_000,  5,  25, 'Isi pensil mekanik 2B 0.5mm isi 12',      12],
            ['ATK-028', 'Rautan Pensil',               'Joyko',         'ALAT_TULIS', 'PCS',   3_500,  5,  20, 'Rautan pensil plastik',                   10],
            ['ATK-029', 'Bantalan Stempel',            'Joyko',         'ALAT_TULIS', 'PCS',  12_000,  2,  10, 'Stamp pad tinta biru ukuran sedang',       4],
            ['ATK-030', 'Pembolong Kertas',            'Kenko',         'ALAT_TULIS', 'PCS',  45_000,  2,   8, 'Perforator kertas 2 lubang',               3],
            ['ATK-031', 'Isi Cutter',                  'NT',            'ALAT_TULIS', 'BOX',   9_000,  3,  15, 'Isi ulang cutter L-300 isi 10',             8],
            ['ATK-032', 'Karet Gelang',                'Generic',       'ALAT_TULIS', 'PKT',   6_000,  3,  15, 'Karet gelang 100 gram',                    8],
            ['ATK-033', 'Lakban Bening 2 inch',        'Daimaru',       'ALAT_TULIS', 'ROLL',  9_000,  5,  25, 'Lakban bening 2" x 90m',                   12],

            // ── Kertas & Formulir ─────────────────────────────────────────────
            ['KER-001', 'Kertas HVS A4 70gr',          'Sinar Dunia',   'KERTAS',     'RIM',  45_000,  5,  30, 'Kertas HVS A4 70gr isi 500 lembar',        4],
            ['KER-002', 'Kertas HVS A4 80gr',          'Paperone',      'KERTAS',     'RIM',  55_000,  5,  20, 'Kertas HVS A4 80gr isi 500 lembar',       15],
            ['KER-003', 'Kertas HVS F4 70gr',          'Sinar Dunia',   'KERTAS',     'RIM',  48_000,  3,  15, 'Kertas HVS folio 70gr isi 500 lembar',    10],
            ['KER-004', 'Buku Tulis 58 Halaman',       'Sidu',          'KERTAS',     'PCS',   4_000, 10,  50, 'Buku tulis garis isi 58 halaman',          24],
            ['KER-005', 'Buku Agenda Harian',          'At-a-Glance',   'KERTAS',     'PCS',  35_000,  2,  10, 'Agenda harian hardcover A5',                5],
            ['KER-006', 'Nota Kontan Kecil',           'Kiky',          'KERTAS',     'PCS',   5_000,  5,  20, 'Buku nota rangkap 2 isi 50 lembar',        10],
            ['KER-007', 'Kertas HVS A3 70gr',          'Sinar Dunia',   'KERTAS',     'RIM',  95_000,  2,  10, 'Kertas HVS A3 70gr isi 500 lembar',        4],
            ['KER-008', 'Kertas Warna A4',             'Sinar Dunia',   'KERTAS',     'RIM',  65_000,  2,  10, 'Kertas HVS warna campur A4 isi 500',       5],
            ['KER-009', 'Kertas Label Stiker No.103',  'Tom & Jerry',   'KERTAS',     'PKT',  14_000,  5,  20, 'Label stiker putih no.103 isi 12 lembar',  10],
            ['KER-010', 'Kertas Thermal 80mm',         'Generic',       'KERTAS',     'ROLL', 13_000,  5,  30, 'Kertas thermal struk 80mm x 60m',          12],
            ['KER-011', 'Buku Tulis Folio 100 Halaman','Sidu',          'KERTAS',     'PCS',  12_000,  5,  25, 'Buku folio bergaris isi 100 halaman',      10],
            ['KER-012', 'Buku Ekspedisi',              'Kiky',          'KERTAS',     'PCS',  18_000,  2,  10, 'Buku pengiriman surat/dokumen',             5],
            ['KER-013', 'Art Carton A4',               'Sinar Dunia',   'KERTAS',     'PKT',  22_000,  2,  10, 'Art carton A4 260gr isi 25 lembar',         5],
            ['KER-014', 'Kuitansi',                    'Kiky',          'KERTAS',     'PCS',   6_000,  5,  20, 'Buku kuitansi rangkap 2',                  10],

            // ── Toner & Tinta Printer ─────────────────────────────────────────
            ['TNR-001', 'Toner HP CF217A',             'HP',            'TONER',      'PCS', 350_000,  2,   6, 'Toner cartridge HP CF217A (M102w)',         1],
            ['TNR-002', 'Toner Canon CRG-328',         'Canon',         'TONER',      'PCS', 320_000,  2,   6, 'Toner cartridge Canon CRG-328',             2],
            ['TNR-003', 'Tinta Epson 003 Hitam',       'Epson',         'TONER',      'BTL',  85_000,  2,   8, 'Tinta Epson 003 black 65ml',                4],
            ['TNR-004', 'Tinta Epson 003 Warna',       'Epson',         'TONER',      'SET', 280_000,  1,   4, 'Tinta Epson 003 set 3 warna (CMY)',         0],
            ['TNR-005', 'Toner HP CE285A',             'HP',            'TONER',      'PCS', 380_000,  2,   6, 'Toner cartridge HP 85A CE285A (P1102)',     3],
            ['TNR-006', 'Tinta Canon GI-790 Hitam',    'Canon',         'TONER',      'BTL',  95_000,  2,   8, 'Tinta Canon GI-790 black 135ml',            4],

            // ── Perlengkapan Kantor ───────────────────────────────────────────
            ['PLG-001', 'Kalkulator Saintifik',        'Casio',         'PERLENGKAPAN','PCS', 125_000,  1,   5, 'Kalkulator Casio FX-350ES',                3],
            ['PLG-002', 'Tempat Pensil Meja',          'Deli',          'PERLENGKAPAN','PCS',  28_000,  2,  10, 'Tempat pensil meja plastik',               5],
            ['PLG-003', 'Bak Surat 2 Tingkat',         'Bantex',        'PERLENGKAPAN','PCS',  55_000,  2,  10, 'Bak surat plastik 2 tingkat',              4],
            ['PLG-004', 'Papan Nama Meja',             'Joyko',         'PERLENGKAPAN','PCS',  22_000,  3,  15, 'Name plate meja akrilik',                  8],
            ['PLG-005', 'Stapler Mini',                'Max',           'PERLENGKAPAN','PCS',  18_000,  2,   8, 'Mini stapler HD-88',                       4],
            ['PLG-006', 'Kalkulator Meja 12 Digit',    'Casio',         'PERLENGKAPAN','PCS', 145_000,  1,   6, 'Kalkulator meja Casio MJ-120D',            3],
            ['PLG-007', 'Baterai AA Alkaline',         'ABC',           'PERLENGKAPAN','PKT',  18_000,  5,  25, 'Baterai alkaline AA isi 4',               10],
            ['PLG-008', 'Baterai AAA Alkaline',        'ABC',           'PERLENGKAPAN','PKT',  17_000,  5,  25, 'Baterai alkaline AAA isi 4',              10],
            ['PLG-009', 'Jam Dinding',                 'Generic',       'PERLENGKAPAN','PCS',  65_000,  1,   4, 'Jam dinding analog 30cm',                  2],

            // ── Perlengkapan Komputer ─────────────────────────────────────────
            ['KOM-001', 'Flash Disk 32GB',             'Sandisk',       'KOMPUTER',   'PCS',  75_000,  2,  10, 'Flash disk USB 3.0 32GB',                   5],
            ['KOM-002', 'Mouse USB Kabel',             'Logitech',      'KOMPUTER',   'PCS',  85_000,  2,   8, 'Mouse USB optik kabel',                     4],
            ['KOM-003', 'Kabel USB-A ke USB-B 1.5m',   'Generic',       'KOMPUTER',   'PCS',  25_000,  2,  10, 'Kabel data printer USB-A ke USB-B 1.5m',    5],
            ['KOM-004', 'CD-R 700MB',                  'Verbatim',      'KOMPUTER',   'PKT',  35_000,  2,   8, 'CD-R 700MB isi 10 pcs',                     4],
            ['KOM-005', 'Keyboard USB',                'Logitech',      'KOMPUTER',   'PCS', 135_000,  2,   8, 'Keyboard USB standar',                      4],
            ['KOM-006', 'Kabel HDMI 1.5m',             'Generic',       'KOMPUTER',   'PCS',  45_000,  2,  10, 'Kabel HDMI 1.5 meter',                      5],
            ['KOM-007', 'Mousepad',                    'Generic',       'KOMPUTER',   'PCS',  20_000,  3,  15, 'Mousepad kain standar',                     8],
            ['KOM-008', 'Kabel LAN Cat6 3m',           'Generic',       'KOMPUTER',   'PCS',  35_000,  3,  15, 'Patch cord LAN Cat6 3 meter',               6],
            ['KOM-009', 'Terminal Listrik 4 Lubang',   'Broco',         'KOMPUTER',   'PCS',  55_000,  2,  10, 'Stop kontak 4 lubang kabel 3 meter',        5],

            // ── Arsip & Penyimpanan ───────────────────────────────────────────
            ['ARS-001', 'Box File Folio',              'Bantex',        'ARSIP',      'PCS',  22_000,  5,  25, 'Box file folio kokoh warna biru',          12],
            ['ARS-002', 'Clear Holder L',              'Joyko',         'ARSIP',      'PKT',  18_000,  5,  20, 'Map plastik L-folder A4 isi 12',           10],
            ['ARS-003', 'Hanging Folder',              'Bantex',        'ARSIP',      'PCS',   7_500, 10,  50, 'Map gantung folio',                        25],
            ['ARS-004', 'Pembatas Ordner A4',          'Joyko',         'ARSIP',      'SET',  12_000,  5,  20, 'Divider kertas A4 12 warna',                8],
            ['ARS-005', 'Label Ordner',                'Joyko',         'ARSIP',      'PKT',   8_000,  5,  20, 'Label punggung ordner isi 10',              10],
            ['ARS-006', 'Tempat Majalah Karton',       'Generic',       'ARSIP',      'PCS',  15_000,  3,  15, 'Tempat majalah/arsip karton',                6],

            // ── Presentasi & Papan Tulis ──────────────────────────────────────
            ['PRS-001', 'Papan Whiteboard 60x90',      'Sakana',        'PRESENTASI', 'PCS', 185_000,  1,   4, 'Papan tulis putih 60x90 cm',                2],
            ['PRS-002', 'Penghapus Whiteboard',        'Snowman',       'PRESENTASI', 'PCS',   9_000,  3,  15, 'Penghapus papan tulis putih',               8],
            ['PRS-003', 'Tinta Spidol Whiteboard',     'Snowman',       'PRESENTASI', 'BTL',  14_000,  3,  15, 'Tinta isi ulang spidol whiteboard 30ml',    8],
            ['PRS-004', 'Kertas Flipchart',            'Generic',       'PRESENTASI', 'PKT',  38_000,  2,  10, 'Kertas flipchart isi 20 lembar',            5],
            ['PRS-005', 'Laser Pointer',               'Generic',       'PRESENTASI', 'PCS',  65_000,  1,   5, 'Laser pointer presenter',                   3],
            ['PRS-006', 'Papan Pengumuman Gabus',      'Generic',       'PRESENTASI', 'PCS', 120_000,  1,   4, 'Papan gabus 60x90 cm bingkai aluminium',     2],
            ['PRS-007', 'Paku Payung',                 'Joyko',         'PRESENTASI', 'BOX',   5_000,  5,  20, 'Push pin warna-warni isi 50',               10],
        ];

        // ─── Seed barang & stok ───────────────────────────────────────────────
        foreach ($items as [$code, $name, $brand, $catCode, $unitCode, $price, $minStock, $maxStock, $desc, $initialQty]) {
            $categoryId = $cat($catCode);
            $unitId     = $unit($unitCode);

            if (! $categoryId || ! $unitId) {
                $this->command->warn("  Lewati {$code}: kategori/satuan tidak ditemukan");
                continue;
            }

            $item = MasterItem::firstOrCreate(
                ['code' => $code],
                [
                    'uuid'        => (string) Str::uuid(),
                    'name'        => $name,
                    'brand'       => $brand,
                    'description' => $desc,
                    'category_id' => $categoryId,
                    'unit_id'     => $unitId,
                    'price'       => $price,
                    'min_stock'   => $minStock,
                    'max_stock'   => $maxStock,
                    'is_active'   => true,
                ]
            );

            $stock = InventoryStock::firstOrCreate(
                ['item_id' => $item->id, 'location_id' => $location->id],
                ['uuid' => (string) Str::uuid(), 'quantity' => 0, 'reserved_quantity' => 0]
            );

            // Saldo awal hanya dibuat bila stok masih nol.
            if ($stock->quantity === 0 && $initialQty > 0) {
                $stock->update(['quantity' => $initialQty]);

                InventoryTransaction::create([
                    'uuid'             => (string) Str::uuid(),
                    'item_id'          => $item->id,
                    'location_id'      => $location->id,
                    'transaction_type' => 'in',
                    'reference_type'   => 'opening_balance',
                    'reference_number' => 'OB-' . date('Ym') . '-' . str_pad($item->id, 3, '0', STR_PAD_LEFT),
                    'quantity_before'  => 0,
                    'quantity_change'  => $initialQty,
                    'quantity_after'   => $initialQty,
                    'notes'            => 'Stok awal (opening balance)',
                    'created_by'       => $admin->id,
                ]);
            }
        }

        $total = count($items);
        $this->command->info("{$total} barang ATK berhasil di-seed dengan stok awal.");
        $this->command->line("  Lokasi: {$location->name} ({$location->code})");
    }
}
