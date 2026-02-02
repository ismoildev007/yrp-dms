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
        Admin::create([
            'name' => 'Super Admin',
            'telegram_id' => '123456789', // O'zingizning Telegram ID
            'phone' => '+998901234567',
            'password' => Hash::make('password'),
        ]);
    }
}
