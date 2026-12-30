<?php

namespace Database\Seeders;

use App\Models\DetailReservasi;
use App\Models\Reservasi;
use App\Models\Unit;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Pengguna demo
        $admin = User::updateOrCreate(
            ['email' => 'admin@dipomelo.test'],
            [
                'name' => 'Admin Dipomelo',
                'no_hp' => '08123456789',
                'password' => 'admin123',
                'role' => 'admin',
            ]
        );

        $selia = User::updateOrCreate(
            ['email' => 'selia@dipomelo.test'],
            [
                'name' => 'Selia',
                'no_hp' => '08987654321',
                'password' => 'selia17',
                'role' => 'pengunjung',
            ]
        );

        // Unit
        $tongkonan = Unit::updateOrCreate(
            ['kode_unit' => 'TNG-001'],
            [
                'nama_unit' => 'Tongkonan Utama',
                'jenis' => 'tongkonan',
                'kapasitas' => 20,
                'tarif_per_hari' => 500000,
                'deskripsi' => null,
                'foto' => 'images/Tongkonan.png',
                'status' => 'aktif',
            ]
        );

        $alang = [];
        for ($i = 1; $i <= 5; $i++) {
            $alang[$i] = Unit::updateOrCreate(
                ['kode_unit' => 'ALG-00' . $i],
                [
                    'nama_unit' => 'Alang ' . $i,
                    'jenis' => 'alang',
                    'kapasitas' => 4,
                    'tarif_per_hari' => 150000,
                    'deskripsi' => null,
                    'foto' => 'images/5_Alang.png',
                    'status' => 'aktif',
                ]
            );
        }

        $camping = Unit::updateOrCreate(
            ['kode_unit' => 'CMP-001'],
            [
                'nama_unit' => 'Camping Ground',
                'jenis' => 'camping',
                'kapasitas' => 50,
                'tarif_per_hari' => 50000,
                'deskripsi' => null,
                'foto' => 'images/Camping_ground.png',
                'status' => 'aktif',
            ]
        );

        // Data lengkap unit penginapan bersumber dari dipomelopindan.com/akomodasi
        // (diakses 30 November 2026). Tarif/kapasitas/deskripsi di bawah adalah data resmi.

        // Cliff Villa: 5 unit (perbarui jika sudah ada).
        $villa = [];
        for ($i = 1; $i <= 5; $i++) {
            $villa[$i] = Unit::updateOrCreate(
                ['kode_unit' => 'VLL-00' . $i],
                [
                    'nama_unit' => 'Cliff Villa ' . $i,
                    'jenis' => 'villa',
                    'kapasitas' => 10,
                    'tarif_per_hari' => 1750000,
                    'deskripsi' => 'Vila putih modern di punggung bukit. 3-4 orang, maksimal 10 orang (1 kasur). Kamar mandi dalam, TV LED. Termasuk sarapan 3 orang dan 3 tiket masuk.',
                    'foto' => 'images/Villa_cliff.png',
                    'status' => 'aktif',
                ]
            );
        }

        // Contoh reservasi 1: menunggu
        $masuk1 = Carbon::today();
        $keluar1 = Carbon::today()->addDays(2);
        $durasi1 = $masuk1->diffInDays($keluar1) + 1;
        $tarif1 = $alang[1]->tarif_per_hari;
        $subtotal1 = $tarif1 * $durasi1;

        $reservasi1 = Reservasi::updateOrCreate(
            ['kode_reservasi' => 'RSV-0001'],
            [
                'user_id' => $selia->id,
                'tanggal_masuk' => $masuk1,
                'tanggal_keluar' => $keluar1,
                'jumlah_orang' => 4,
                'keperluan' => 'menginap',
                'total_biaya' => $subtotal1,
                'status' => 'menunggu',
                'catatan' => null,
            ]
        );
        DetailReservasi::updateOrCreate(
            ['reservasi_id' => $reservasi1->id, 'unit_id' => $alang[1]->id],
            [
                'tarif' => $tarif1,
                'subtotal' => $subtotal1,
            ]
        );

        // Contoh reservasi 2: dikonfirmasi
        $masuk2 = Carbon::today()->addDays(5);
        $keluar2 = Carbon::today()->addDays(6);
        $durasi2 = $masuk2->diffInDays($keluar2) + 1;
        $tarif2 = $camping->tarif_per_hari;
        $subtotal2 = $tarif2 * $durasi2;

        $reservasi2 = Reservasi::updateOrCreate(
            ['kode_reservasi' => 'RSV-0002'],
            [
                'user_id' => $selia->id,
                'tanggal_masuk' => $masuk2,
                'tanggal_keluar' => $keluar2,
                'jumlah_orang' => 10,
                'keperluan' => 'camping',
                'total_biaya' => $subtotal2,
                'status' => 'dikonfirmasi',
                'catatan' => null,
            ]
        );
        DetailReservasi::updateOrCreate(
            ['reservasi_id' => $reservasi2->id, 'unit_id' => $camping->id],
            [
                'tarif' => $tarif2,
                'subtotal' => $subtotal2,
            ]
        );

        // Contoh reservasi 3: selesai
        $masuk3 = Carbon::today()->subDays(10);
        $keluar3 = Carbon::today()->subDays(10);
        $durasi3 = 1;
        $tarif3 = $tongkonan->tarif_per_hari;
        $subtotal3 = $tarif3 * $durasi3;

        $reservasi3 = Reservasi::updateOrCreate(
            ['kode_reservasi' => 'RSV-0003'],
            [
                'user_id' => $selia->id,
                'tanggal_masuk' => $masuk3,
                'tanggal_keluar' => $keluar3,
                'jumlah_orang' => 15,
                'keperluan' => 'ibadah',
                'total_biaya' => $subtotal3,
                'status' => 'selesai',
                'catatan' => null,
            ]
        );
        DetailReservasi::updateOrCreate(
            ['reservasi_id' => $reservasi3->id, 'unit_id' => $tongkonan->id],
            [
                'tarif' => $tarif3,
                'subtotal' => $subtotal3,
            ]
        );
    }
}