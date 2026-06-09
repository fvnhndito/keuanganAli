<?php

namespace Database\Seeders;

use App\Models\CashAccount;
use App\Models\TransactionCategory;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate([
            'email' => 'admin@organisasi.local',
        ], [
            'name' => 'Admin Sistem',
            'role' => 'admin_sistem',
            'password' => Hash::make('password123'),
        ]);

        User::query()->updateOrCreate([
            'email' => 'bendahara@organisasi.local',
        ], [
            'name' => 'Bendahara',
            'role' => 'bendahara',
            'password' => Hash::make('password123'),
        ]);

        User::query()->updateOrCreate([
            'email' => 'manajer@organisasi.local',
        ], [
            'name' => 'Manajer Inti',
            'role' => 'manajer_inti',
            'password' => Hash::make('password123'),
        ]);

        CashAccount::query()->updateOrCreate([
            'name' => 'Kas Utama',
        ], [
            'type' => 'kas',
            'description' => 'Kas harian organisasi',
        ]);

        CashAccount::query()->updateOrCreate([
            'name' => 'Bank Operasional',
        ], [
            'type' => 'bank',
            'description' => 'Rekening bank untuk operasional',
        ]);

        TransactionCategory::query()->updateOrCreate([
            'name' => 'Iuran Anggota',
        ], [
            'type' => 'masuk',
            'description' => 'Pemasukan iuran rutin anggota',
        ]);

        TransactionCategory::query()->updateOrCreate([
            'name' => 'Donasi',
        ], [
            'type' => 'masuk',
            'description' => 'Pemasukan dari donasi',
        ]);

        TransactionCategory::query()->updateOrCreate([
            'name' => 'Konsumsi Kegiatan',
        ], [
            'type' => 'keluar',
            'description' => 'Pengeluaran konsumsi acara',
        ]);

        TransactionCategory::query()->updateOrCreate([
            'name' => 'ATK',
        ], [
            'type' => 'keluar',
            'description' => 'Pengeluaran alat tulis kantor',
        ]);
    }
}
