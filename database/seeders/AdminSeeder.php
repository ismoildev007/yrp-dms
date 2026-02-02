<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Test admin user
        Admin::create([
            'name' => 'Admin',
            'telegram_id' => '123456789',
            'phone' => '+998901234567',
            'password' => Hash::make('password'),
        ]);

        // O'zingizning ma'lumotlaringizni qo'shish uchun:
        // Admin::create([
        //     'name' => 'Ismingiz',
        //     'telegram_id' => 'telegram_id_ni_bu_yerga', // @userinfobot dan oling
        //     'phone' => '+998XXXXXXXXX',
        //     'password' => Hash::make('your_password'),
        // ]);
    }
}
