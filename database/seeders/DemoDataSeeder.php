<?php

namespace Database\Seeders;

use App\Models\Approval;
use App\Models\MasterDepartment;
use App\Models\MasterItem;
use App\Models\Requests\Request;
use App\Models\Requests\RequestItem;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Data demo agar dashboard terlihat hidup:
 * - 5 departemen + 5 user requester (satu per departemen)
 * - +-47 request tersebar 30 hari terakhir, status campur
 *   (kurva 14 hari, donat komposisi, bar departemen, top items,
 *   duplicate warning & pending approval ikut terisi)
 * - judul request selalu cocok dengan barang yang diminta
 *
 * Idempotent: dilewati bila tabel requests sudah berisi >= 20 baris.
 * Jalankan: php artisan db:seed --class=DemoDataSeeder
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        if (Request::count() >= 20) {
            $this->command->info('DemoDataSeeder dilewati: tabel requests sudah berisi data.');
            return;
        }

        mt_srand(20261007);

        // --- 1. Departemen ---------------------------------------------------
        $departments = collect([
            ['DEPT-IT',  'Teknologi Informasi'],
            ['DEPT-KEU', 'Keuangan'],
            ['DEPT-SDM', 'SDM & Umum'],
            ['DEPT-OPS', 'Operasional'],
            ['DEPT-MKT', 'Pemasaran'],
        ])->map(fn($d) => MasterDepartment::firstOrCreate(
            ['code' => $d[0]],
            ['name' => $d[1], 'is_active' => true]
        ));

        // --- 2. User requester demo -----------------------------------------
        // [nama, email, kode departemen, employee_id, telepon]
        $demoUsers = [
            ['Budi Hartono', 'budi.it@satuatk.id',  'DEPT-IT',  'EMP-1001', '081200001001'],
            ['Siti Rahayu',  'siti.keu@satuatk.id', 'DEPT-KEU', 'EMP-1002', '081200001002'],
            ['Andi Pratama', 'andi.sdm@satuatk.id', 'DEPT-SDM', 'EMP-1003', '081200001003'],
            ['Dewi Lestari', 'dewi.ops@satuatk.id', 'DEPT-OPS', 'EMP-1004', '081200001004'],
            ['Rudi Santoso', 'rudi.mkt@satuatk.id', 'DEPT-MKT', 'EMP-1005', '081200001005'],
        ];

        $requesters = collect($demoUsers)->map(function ($u) use ($departments) {
            $dept = $departments->firstWhere('code', $u[2]);
            $user = User::firstOrCreate(
                ['email' => $u[1]],
                [
                    'name'           => $u[0],
                    'employee_id'    => $u[3],
                    'phone'          => $u[4],
                    'password'       => Hash::make('password'),
                    'is_active'      => true,
                    'approval_level' => 0,
                    'department_id'  => $dept->id,
                ]
            );
            $user->assignRole('Requester');

            return $user;
        });

        // User requester bawaan ikut diberi departemen bila masih kosong,
        // supaya dashboard-nya ikut terisi.
        $defaultRequester = User::where('email', 'user@gmail.com')->first();
        if ($defaultRequester && ! $defaultRequester->department_id) {
            $defaultRequester->department_id = $departments->firstWhere('code', 'DEPT-SDM')->id;
            $defaultRequester->save();
            $requesters->push($defaultRequester);
        }

        $sm = User::where('email', 'sm@gmail.com')->first();
        $gm = User::where('email', 'gm@gmail.com')->first();

        // --- 3. Barang aktif (kode => id) -----------------------------------
        $itemIdByCode = MasterItem::where('is_active', true)->pluck('id', 'code');

        if ($itemIdByCode->isEmpty()) {
            $this->command->warn('DemoDataSeeder dibatalkan: tabel master_items kosong (jalankan ItemSeeder dulu).');
            return;
        }

        // --- 4. Template permintaan -----------------------------------------
        // [judul, deskripsi, [kode barang => [qty min, qty max]]]
        $templates = [
            ['Pengadaan ATK bulanan', 'Kebutuhan rutin alat tulis harian tim.', [
                'ATK-001' => [10, 30], 'ATK-002' => [5, 15], 'ATK-003' => [6, 12],
                'ATK-007' => [6, 12], 'ATK-015' => [3, 8],  'ATK-012' => [2, 5],
            ]],
            ['Restock kertas HVS dan amplop', 'Stok kertas di ruangan hampir habis.', [
                'KER-001' => [3, 8], 'KER-002' => [2, 5], 'KER-003' => [1, 4], 'ATK-021' => [1, 3],
            ]],
            ['Kebutuhan alat tulis rapat kerja', 'Perlengkapan untuk rapat kerja bulanan.', [
                'ATK-004' => [3, 6], 'ATK-006' => [4, 8], 'ATK-020' => [2, 5],
                'KER-004' => [5, 12], 'ATK-001' => [5, 10],
            ]],
            ['Permintaan toner printer', 'Toner printer lantai habis.', [
                'TNR-001' => [1, 2], 'TNR-002' => [1, 2], 'TNR-005' => [1, 2],
            ]],
            ['Kebutuhan tinta printer', 'Tinta printer inkjet mulai habis.', [
                'TNR-003' => [1, 3], 'TNR-004' => [1, 2], 'TNR-006' => [1, 2],
            ]],
            ['Kebutuhan map dan ordner arsip', 'Merapikan arsip dokumen tahun berjalan.', [
                'ATK-022' => [10, 25], 'ATK-023' => [2, 6], 'ARS-001' => [2, 6],
                'ARS-002' => [2, 5],   'ARS-005' => [1, 3],
            ]],
            ['Permintaan mendesak presentasi pimpinan', 'Dibutuhkan untuk presentasi dalam waktu dekat.', [
                'PRS-005' => [1, 1], 'ATK-004' => [2, 4], 'PRS-004' => [1, 2], 'ATK-020' => [1, 3],
            ]],
            ['Restock pulpen dan spidol whiteboard', 'Stok pulpen dan spidol di ruang kerja menipis.', [
                'ATK-001' => [10, 25], 'ATK-025' => [5, 12], 'ATK-004' => [3, 8], 'ATK-005' => [2, 6],
            ]],
            ['Kebutuhan ATK karyawan baru', 'Perlengkapan kerja untuk karyawan yang baru bergabung.', [
                'ATK-001' => [2, 5], 'ATK-003' => [2, 4], 'ATK-023' => [1, 2], 'KOM-001' => [1, 2],
                'KOM-002' => [1, 2], 'PLG-002' => [1, 2], 'PLG-004' => [1, 2],
            ]],
            ['Pengadaan kalkulator dan tempat pensil', 'Penggantian perlengkapan meja yang rusak.', [
                'PLG-001' => [1, 2], 'PLG-006' => [1, 3], 'PLG-002' => [2, 5], 'PLG-005' => [1, 3],
            ]],
            ['Restock sticky note dan klip kertas', 'Stok perlengkapan penjepit dan penanda habis.', [
                'ATK-020' => [3, 8], 'ATK-016' => [2, 5], 'ATK-017' => [2, 5], 'ATK-024' => [1, 3],
            ]],
            ['Perlengkapan komputer tim', 'Penggantian aksesori komputer yang rusak.', [
                'KOM-002' => [1, 3], 'KOM-005' => [1, 3], 'KOM-003' => [2, 4],
                'KOM-006' => [1, 2], 'KOM-009' => [1, 2],
            ]],
            ['Kebutuhan papan tulis ruang rapat', 'Perlengkapan ruang rapat baru.', [
                'PRS-001' => [1, 1], 'PRS-002' => [1, 3], 'PRS-003' => [2, 4], 'PRS-007' => [1, 2],
            ]],
            ['Perlengkapan administrasi keuangan', 'Kebutuhan dokumen dan kuitansi bulanan.', [
                'KER-006' => [2, 5], 'KER-014' => [2, 5], 'ATK-029' => [1, 2],
                'ATK-030' => [1, 1], 'ATK-018' => [2, 4],
            ]],
            ['Baterai dan perlengkapan harian', 'Kebutuhan harian operasional kantor.', [
                'PLG-007' => [2, 5], 'PLG-008' => [2, 5], 'ATK-033' => [2, 4], 'ATK-014' => [2, 4],
            ]],
        ];

        $deliveryPoints = [
            'Gudang Utama',
            'Ruang Rapat Lt.2',
            'Resepsionis Lt.1',
            'Ruang Kerja Lt.3',
            'Ruang Arsip Lt.1',
        ];

        $rejectionNotes = [
            'Anggaran periode ini belum tersedia.',
            'Stok masih mencukupi, mohon cek kembali kebutuhan.',
            'Jumlah permintaan terlalu besar, mohon diajukan ulang.',
        ];

        // status => jumlah (total 45)
        $plan = array_merge(
            array_fill(0, 14, Request::STATUS_FULFILLED),
            array_fill(0, 8, Request::STATUS_APPROVED),
            array_fill(0, 8, Request::STATUS_SUBMITTED),
            array_fill(0, 4, Request::STATUS_PARTIALLY_APPROVED),
            array_fill(0, 5, Request::STATUS_REJECTED),
            array_fill(0, 3, Request::STATUS_CANCELLED),
            array_fill(0, 3, Request::STATUS_DRAFT),
        );
        shuffle($plan);

        $seqCache = [];
        $nextNumber = function (Carbon $date) use (&$seqCache) {
            $prefix = 'REQ-' . $date->format('Ym') . '-';
            if (! isset($seqCache[$prefix])) {
                $max = Request::where('request_number', 'like', $prefix . '%')->max('request_number');
                $seqCache[$prefix] = $max ? ((int) substr($max, -4)) + 1 : 1;
            }

            return $prefix . str_pad($seqCache[$prefix]++, 4, '0', STR_PAD_LEFT);
        };

        foreach ($plan as $status) {
            // 60% dalam 14 hari terakhir (kurva hidup), sisanya hari ke-15 s.d. 35
            $daysAgo = mt_rand(1, 100) <= 60 ? mt_rand(0, 13) : mt_rand(14, 34);
            $created = Carbon::now()->subDays($daysAgo)->setTime(mt_rand(8, 16), mt_rand(0, 59), 0);

            $user = $requesters->random();
            $deptId = $user->department_id ?? $departments->random()->id;

            $isDraft  = $status === Request::STATUS_DRAFT;
            $isUrgent = mt_rand(1, 100) <= 15;

            [$title, $description, $pool] = $templates[array_rand($templates)];

            $req = new Request([
                'uuid'           => (string) Str::uuid(),
                'request_number' => $nextNumber($created),
                'title'          => $title,
                'description'    => $description,
                'category'       => $isUrgent ? Request::CATEGORY_URGENT : Request::CATEGORY_REGULAR,
                'status'         => $status,
                'department_id'  => $deptId,
                'requested_by'   => $user->id,
                'needed_date'    => $created->copy()->addDays(mt_rand(7, 14))->toDateString(),
                'delivery_point' => $deliveryPoints[array_rand($deliveryPoints)],
                'notes'          => $isUrgent ? 'Dibutuhkan segera, mohon diprioritaskan.' : null,
                'submitted_at'   => $isDraft ? null : $created->copy()->addHours(mt_rand(1, 5)),
                'fulfilled_at'   => $status === Request::STATUS_FULFILLED
                    ? $created->copy()->addDays(mt_rand(2, 6))
                    : null,
            ]);
            $req->created_at = $created;
            $req->updated_at = $created;
            $req->save();

            // --- 2 s.d. 4 barang dari template ---
            $codes = collect(array_keys($pool))
                ->filter(fn($code) => $itemIdByCode->has($code))
                ->shuffle()
                ->take(mt_rand(2, 4));

            foreach ($codes as $code) {
                [$qMin, $qMax] = $pool[$code];
                $qty = mt_rand($qMin, $qMax);

                $itemStatus   = 'pending';
                $qtyApproved  = null;
                $qtyFulfilled = null;

                if (in_array($status, [Request::STATUS_APPROVED, Request::STATUS_PARTIALLY_APPROVED, Request::STATUS_FULFILLED], true)) {
                    $itemStatus  = 'approved';
                    $qtyApproved = $qty;
                }
                if ($status === Request::STATUS_FULFILLED) {
                    $itemStatus   = 'fulfilled';
                    $qtyFulfilled = $qty;
                }
                if ($status === Request::STATUS_REJECTED) {
                    $itemStatus  = 'rejected';
                    $qtyApproved = 0;
                }

                $ri = new RequestItem([
                    'request_id'         => $req->id,
                    'item_id'            => $itemIdByCode[$code],
                    'quantity_requested' => $qty,
                    'quantity_approved'  => $qtyApproved,
                    'quantity_fulfilled' => $qtyFulfilled,
                    'status'             => $itemStatus,
                ]);
                $ri->created_at = $created;
                $ri->updated_at = $created;
                $ri->save();
            }

            // --- Rantai approval ringkas ---
            $this->seedApprovals($req, $status, $sm, $gm, $rejectionNotes[array_rand($rejectionNotes)]);
        }

        // --- 5. Pasangan duplikat (memicu duplicate warning) ------------------
        // Request sama (user + barang sama) dalam 7 hari terakhir.
        $dupItem = $itemIdByCode['KER-001'] ?? null;

        if ($dupItem) {
            $dupUser = $requesters->first();
            $dupDept = $dupUser->department_id ?? $departments->first()->id;

            foreach ([5, 3] as $daysAgo) {
                $created = Carbon::now()->subDays($daysAgo)->setTime(10, 15, 0);

                $req = new Request([
                    'uuid'           => (string) Str::uuid(),
                    'request_number' => $nextNumber($created),
                    'title'          => 'Permintaan susulan kertas HVS',
                    'description'    => 'Kertas HVS A4 kembali habis sebelum stok datang.',
                    'category'       => Request::CATEGORY_REGULAR,
                    'status'         => Request::STATUS_SUBMITTED,
                    'department_id'  => $dupDept,
                    'requested_by'   => $dupUser->id,
                    'needed_date'    => $created->copy()->addDays(7)->toDateString(),
                    'delivery_point' => 'Gudang Utama',
                    'submitted_at'   => $created->copy()->addHour(),
                ]);
                $req->created_at = $created;
                $req->updated_at = $created;
                $req->save();

                $ri = new RequestItem([
                    'request_id'         => $req->id,
                    'item_id'            => $dupItem,
                    'quantity_requested' => 5,
                    'status'             => 'pending',
                ]);
                $ri->created_at = $created;
                $ri->updated_at = $created;
                $ri->save();

                $this->seedApprovals($req, Request::STATUS_SUBMITTED, $sm, $gm);
            }
        }

        $this->command->info('Data demo berhasil di-seed: 5 departemen, 5 user requester, +-47 request 30 hari terakhir.');
        $this->command->line('  Login demo: budi.it@satuatk.id / password (dan 4 akun requester lain, lihat seeder).');
    }

    /**
     * Rantai approval ringkas yang konsisten dengan status request.
     */
    private function seedApprovals(Request $req, string $status, ?User $sm, ?User $gm, ?string $rejectNote = null): void
    {
        $at = $req->submitted_at ?? $req->created_at;

        $make = function (int $level, int $requiredLevel, string $st, ?User $approver, ?Carbon $actionAt = null, ?string $notes = null) use ($req, $at) {
            Approval::create([
                'uuid'           => (string) Str::uuid(),
                'request_id'     => $req->id,
                'level'          => $level,
                'required_level' => $requiredLevel,
                'status'         => $st,
                'approver_id'    => $approver?->id,
                'notes'          => $notes,
                'action_at'      => $actionAt,
                'due_at'         => $st === 'pending' ? $at->copy()->addDays(2) : null,
            ]);
        };

        match ($status) {
            Request::STATUS_SUBMITTED => $make(1, 1, 'pending', $sm),
            Request::STATUS_APPROVED => $make(1, 1, 'approved', $sm, $at->copy()->addDay()),
            Request::STATUS_PARTIALLY_APPROVED => [
                $make(1, 1, 'approved', $sm, $at->copy()->addDay()),
                $make(2, 2, 'pending', $gm),
            ],
            Request::STATUS_REJECTED => $make(1, 1, 'rejected', $sm, $at->copy()->addDay(), $rejectNote),
            Request::STATUS_FULFILLED => [
                $make(1, 1, 'approved', $sm, $at->copy()->addDay()),
                $make(2, 2, 'approved', $gm, $at->copy()->addDays(2)),
            ],
            default => null,
        };
    }
}
