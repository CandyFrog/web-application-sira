<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\LetterRequest;
use App\Models\Complaint;
use App\Models\Due;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Admin Account
        $admin = User::create([
            'nik' => '3171010101010001',
            'name' => 'Bapak Handoko (Ketua RT 05)',
            'email' => 'admin@rt05.id',
            'phone' => '081299887766',
            'address' => 'Jl. Mawar Indah No. 01, RT 05 / RW 02',
            'role' => 'admin',
            'is_verified' => true,
            'password' => Hash::make('password'),
        ]);

        // 2. Create Verified Warga Accounts
        $warga1 = User::create([
            'nik' => '3171010202020002',
            'name' => 'Budi Santoso',
            'email' => 'budi@gmail.com',
            'phone' => '081311223344',
            'address' => 'Jl. Mawar Indah No. 12, RT 05 / RW 02',
            'role' => 'warga',
            'is_verified' => true,
            'password' => Hash::make('password'),
        ]);

        $warga2 = User::create([
            'nik' => '3171010303030003',
            'name' => 'Siti Rahmawati',
            'email' => 'siti@gmail.com',
            'phone' => '081544556677',
            'address' => 'Jl. Melati Utama No. 08, RT 05 / RW 02',
            'role' => 'warga',
            'is_verified' => true,
            'password' => Hash::make('password'),
        ]);

        $warga3 = User::create([
            'nik' => '3171010404040004',
            'name' => 'Agus Setiawan',
            'email' => 'agus@gmail.com',
            'phone' => '081788990011',
            'address' => 'Jl. Anggrek Blok B No. 05, RT 05 / RW 02',
            'role' => 'warga',
            'is_verified' => true,
            'password' => Hash::make('password'),
        ]);

        // 3. Create Unverified Warga Account (pending approval)
        $wargaPending = User::create([
            'nik' => '3171010505050005',
            'name' => 'Rina Melati',
            'email' => 'rina@gmail.com',
            'phone' => '081922334455',
            'address' => 'Jl. Mawar Indah No. 20, RT 05 / RW 02',
            'role' => 'warga',
            'is_verified' => false,
            'password' => Hash::make('password'),
        ]);

        // 4. Seed Letter Requests
        LetterRequest::create([
            'user_id' => $warga1->id,
            'letter_number' => '470/015/RT05/VIII/2026',
            'letter_type' => 'Pengantar SKCK',
            'purpose' => 'Persyaratan melamar pekerjaan di PT Teknologi Nusantara',
            'status' => 'approved',
            'admin_note' => 'Dokumen lengkap. Surat pengantar telah ditandatangani Ketua RT.',
            'processed_at' => now()->subDays(2),
        ]);

        LetterRequest::create([
            'user_id' => $warga2->id,
            'letter_type' => 'Pengantar KTP',
            'purpose' => 'Pengurusan pergantian KTP elektronik yang rusak',
            'status' => 'pending',
        ]);

        LetterRequest::create([
            'user_id' => $warga3->id,
            'letter_type' => 'Surat Keterangan Kelahiran',
            'purpose' => 'Pengurusan akta kelahiran anak pertama',
            'status' => 'rejected',
            'admin_note' => 'Mohon melengkapi fotokopi Kartu Keluarga terbaru terlebih dahulu.',
            'processed_at' => now()->subDays(1),
        ]);

        // 5. Seed Complaints
        Complaint::create([
            'user_id' => $warga1->id,
            'title' => 'Lampu Jalan Blok C Padam',
            'description' => 'Lampu penerangan jalan umum di depan rumah No. 12 padam sejak 2 hari lalu, kondisi jalan sangat gelap saat malam.',
            'photo' => null,
            'status' => 'resolved',
            'admin_response' => 'Lampu Bohlam LED sudah diganti oleh tim seksi sarpras RT pada tanggal 11 Agustus 2026.',
            'status_updated_at' => now()->subDays(1),
        ]);

        Complaint::create([
            'user_id' => $warga2->id,
            'title' => 'Penumpukan Sampah di Depan Lapangan RT',
            'description' => 'Bak sampah umum mengalami penumpukan karena armada kebersihan terlambat mengambil selama 3 hari.',
            'photo' => null,
            'status' => 'process',
            'admin_response' => 'Pengurus RT sudah mengontak dinas kebersihan kecamatan, armada tambahan dikirim sore ini.',
            'status_updated_at' => now()->subHours(5),
        ]);

        Complaint::create([
            'user_id' => $warga3->id,
            'title' => 'Saluran Air/Got Tersumbat',
            'description' => 'Drainase di sekitar gang 3 meluap saat hujan deras karena terdapat endapan lumpur dan sampah plastik.',
            'photo' => null,
            'status' => 'pending',
        ]);

        // 6. Seed Dues (Iuran Bulanan)
        $months = ['Juni 2026', 'Juli 2026', 'Agustus 2026'];
        $wargas = [$warga1, $warga2, $warga3];

        foreach ($wargas as $w) {
            foreach ($months as $idx => $m) {
                $isPaid = ($idx < 2) || ($w->id === $warga1->id); // older months paid, current month mixed
                Due::create([
                    'user_id' => $w->id,
                    'month_year' => $m,
                    'amount' => 50000,
                    'status' => $isPaid ? 'paid' : 'unpaid',
                    'payment_date' => $isPaid ? now()->subDays(10 * (3 - $idx)) : null,
                    'notes' => $isPaid ? 'Transfer Bank BCA' : 'Belum dibayar',
                ]);
            }
        }
    }
}
