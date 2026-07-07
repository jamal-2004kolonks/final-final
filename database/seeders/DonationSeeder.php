<?php

namespace Database\Seeders;

use App\Models\Donation;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DonationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $donor = User::create([
            'name' => 'متبرع تجريبي',
            'username' => 'donor1',
            'email' => 'donor1@example.com',
            'password' => bcrypt('password'),
            'role' => 'donor',
            'phone' => '0502222222',
            'status' => 'active',
        ]);

        Donation::create([
            'user_id' => $donor->id,
            'amount' => 500,
            'currency' => 'USD',
            'payment_method' => 'بطاقة ائتمانية',
            'status' => 'completed',
            'donated_at' => now(),
        ]);
    }
}
