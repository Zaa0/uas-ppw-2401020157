<?php

namespace Database\Seeders;

use App\Models\Dokumen;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminPassword = env('UAS_ADMIN_PASSWORD');
        $readerPassword = env('UAS_READER_PASSWORD');

        if (! $adminPassword || ! $readerPassword) {
            throw new RuntimeException('Set UAS_ADMIN_PASSWORD and UAS_READER_PASSWORD in .env before seeding.');
        }

        $admin = User::updateOrCreate(
            ['email' => 'admin@uas.test'],
            ['name' => 'Admin Arsip', 'password' => Hash::make($adminPassword), 'role' => 'admin']
        );
        $reader = User::updateOrCreate(
            ['email' => 'pembaca@uas.test'],
            ['name' => 'Pembaca Program Studi', 'password' => Hash::make($readerPassword), 'role' => 'pembaca']
        );

        unset($admin, $reader);

        $akademik = Kategori::updateOrCreate(['nama' => 'Akademik']);
        $operasional = Kategori::updateOrCreate(['nama' => 'Operasional']);

        Dokumen::updateOrCreate(
            ['nomor' => 'DK001'],
            ['judul' => 'Panduan Praktikum', 'kategori_id' => $akademik->id]
        );
        Dokumen::updateOrCreate(
            ['nomor' => 'DK002'],
            ['judul' => 'SOP Laboratorium', 'kategori_id' => $operasional->id]
        );
    }
}
