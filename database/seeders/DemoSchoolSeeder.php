<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\AppNotification;
use App\Models\BudgetAccount;
use App\Models\BudgetDetail;
use App\Models\BudgetPlan;
use App\Models\FiscalYear;
use App\Models\FundingSource;
use App\Models\Program;
use App\Models\Role;
use App\Models\School;
use App\Models\SchoolEmployee;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/** Data DEMO saja: SD Negeri 001 Maju Jaya, TA 2025. Semua angka bersifat dummy. */
class DemoSchoolSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $school = School::create([
                'npsn' => '10000001', 'name' => 'SD Negeri 001 Maju Jaya', 'level' => 'SD',
                'address' => 'Jl. Pendidikan No. 1', 'district' => 'Kecamatan Contoh', 'city' => 'Kota Contoh',
                'province' => 'Provinsi Contoh', 'phone' => '021-0000000', 'email' => 'sdn001@example.sch.id',
                'principal_name' => 'Drs. Ahmad Santoso, M.Pd.', 'principal_nip' => '196801011990011001',
                'treasurer_name' => 'Siti Rahmawati, S.Pd.', 'treasurer_nip' => '198505052010012002',
            ]);
            $school->profile()->create(['accreditation' => 'A', 'ownership_status' => 'Negeri']);

            $sid = $school->id;
            $users = [
                ['admin', 'Administrator', 'administrator'],
                ['kepsek', 'Drs. Ahmad Santoso, M.Pd.', 'kepala-sekolah'],
                ['bendahara', 'Siti Rahmawati, S.Pd.', 'bendahara'],
                ['operator', 'Budi Operator', 'operator'],
                ['perencana', 'Dewi Perencana, S.Pd.', 'tim-perencana'],
                ['auditor', 'Rudi Auditor', 'auditor'],
            ];
            foreach ($users as [$username, $name, $role]) {
                User::create([
                    'school_id' => $sid, 'role_id' => Role::where('slug', $role)->value('id'),
                    'name' => $name, 'username' => $username, 'email' => "$username@example.test",
                    'password' => 'password', // GANTI di produksi
                ]);
            }

            foreach ([['196801011990011001', 'Drs. Ahmad Santoso, M.Pd.', 'Kepala Sekolah'], ['198505052010012002', 'Siti Rahmawati, S.Pd.', 'Bendahara BOS']] as [$nip, $n, $pos]) {
                SchoolEmployee::create(['school_id' => $sid, 'nip' => $nip, 'name' => $n, 'position' => $pos, 'employment_status' => 'PNS']);
            }

            $fy = FiscalYear::create(['school_id' => $sid, 'year' => 2025, 'name' => 'Tahun Anggaran 2025', 'start_date' => '2025-01-01', 'end_date' => '2025-12-31', 'is_active' => true]);

            $sources = collect([['BOS-R', 'BOS Reguler'], ['BOS-K', 'BOS Kinerja'], ['BOSDA', 'BOSDA / Dana Daerah']])
                ->map(fn ($s) => FundingSource::create(['school_id' => $sid, 'code' => $s[0], 'name' => $s[1]]));

            // Kode rekening contoh - DAPAT DIUBAH sesuai ketentuan yang berlaku.
            $accounts = collect([['5.1.02.01', 'Belanja Barang'], ['5.1.02.02', 'Belanja Jasa'], ['5.2.02.01', 'Belanja Modal Peralatan'], ['5.2.03.01', 'Belanja Modal Gedung & Bangunan'], ['5.1.02.04', 'Belanja Perjalanan Dinas']])
                ->map(fn ($a) => BudgetAccount::create(['school_id' => $sid, 'code' => $a[0], 'name' => $a[1]]));

            $programs = collect([['PRG-01', 'Sarana dan Prasarana'], ['PRG-02', 'Peningkatan Mutu Pembelajaran'], ['PRG-03', 'Pengembangan Pendidik'], ['PRG-04', 'Kesiswaan dan Ekstrakurikuler']])
                ->map(fn ($p) => Program::create(['school_id' => $sid, 'code' => $p[0], 'name' => $p[1]]));

            // 24 kegiatan; total anggaran = Rp312.500.000
            $list = [
                ['Pembelian Alat Peraga', 25000000, '2025-04-15', 1, 2], ['Perbaikan Ruang Kelas', 40000000, '2025-04-10', 0, 3],
                ['Pelatihan Guru', 15000000, '2025-04-05', 2, 1], ['Pengadaan Buku', 30000000, '2025-04-01', 1, 0],
            ];
            $names = ['Pengadaan Meja dan Kursi', 'Perawatan Perpustakaan', 'Lomba Akademik', 'Kegiatan Pramuka', 'Pemeliharaan Sanitasi', 'Pengadaan Komputer Kelas',
                'Workshop Kurikulum', 'Asesmen Kompetensi', 'Kegiatan Olahraga', 'Peringatan Hari Besar', 'Pengadaan ATK', 'Langganan Daya dan Jasa',
                'Pemeliharaan Taman', 'Bimbingan Belajar', 'Seni dan Budaya', 'Kunjungan Edukatif', 'Pengadaan Alat Kebersihan', 'Perawatan Alat Olahraga',
                'Kegiatan UKS', 'Penerimaan Peserta Didik Baru'];
            foreach ($names as $i => $n) {
                $list[] = [$n, $i < 10 ? 10000000 : 10250000, sprintf('2025-%02d-%02d', 3 - intdiv($i, 10), 25 - ($i % 10)), $i % 3, $i % 5];
            }

            $plan = BudgetPlan::create(['school_id' => $sid, 'fiscal_year_id' => $fy->id, 'number' => 'RKAS/2025/001', 'title' => 'RKAS SD Negeri 001 Maju Jaya TA 2025', 'status' => 'disahkan', 'approved_at' => '2025-01-10']);

            $details = [];
            foreach ($list as $i => [$name, $amount, $date, $pi, $ai]) {
                $act = Activity::create(['school_id' => $sid, 'program_id' => $programs[$pi % 4]->id, 'code' => sprintf('KGT-%02d', $i + 1), 'name' => $name, 'start_date' => $date, 'end_date' => $date]);
                $details[$i] = BudgetDetail::create([
                    'school_id' => $sid, 'budget_plan_id' => $plan->id, 'program_id' => $act->program_id, 'activity_id' => $act->id,
                    'budget_account_id' => $accounts[$ai]->id, 'funding_source_id' => $sources[$i % 3]->id,
                    'description' => $name, 'volume' => 5, 'unit' => 'paket', 'unit_price' => $amount / 5,
                ]);
            }

            // Realisasi demo = Rp98.750.000 (40jt + 30jt + 10jt + 8,75jt + 10jt)
            $real = [[1, 40000000], [3, 30000000], [0, 10000000], [4, 8750000], [5, 10000000]];
            foreach ($real as $n => [$idx, $amount]) {
                $d = $details[$idx];
                $trx = Transaction::create([
                    'school_id' => $sid, 'fiscal_year_id' => $fy->id, 'funding_source_id' => $d->funding_source_id,
                    'number' => sprintf('TRX/2025/%04d', $n + 1), 'date' => sprintf('2025-04-%02d', 2 + $n * 3),
                    'recipient' => 'Penyedia Demo ' . ($n + 1), 'description' => 'Pembayaran ' . $d->description,
                    'subtotal' => $amount, 'total' => $amount,
                ]);
                TransactionDetail::create([
                    'transaction_id' => $trx->id, 'budget_detail_id' => $d->id, 'activity_id' => $d->activity_id,
                    'budget_account_id' => $d->budget_account_id, 'description' => $d->description, 'volume' => 1, 'unit_price' => $amount,
                ]);
            }

            foreach ([['Update aplikasi RKAS versi 1.0.1 telah tersedia.', 'danger', '2025-04-12'], ['Batas pelaporan RKAS paling lambat 30 Juni 2025.', 'warning', '2025-04-01'], ['Pastikan data sudah sesuai sebelum cetak laporan.', 'warning', '2025-03-25']] as [$msg, $type, $dt]) {
                AppNotification::create(['school_id' => $sid, 'title' => $msg, 'type' => $type, 'created_at' => $dt, 'updated_at' => $dt]);
            }
        });
    }
}
