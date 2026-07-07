<?php

namespace Database\Seeders;

use App\Models\Beneficiary;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BeneficiarySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('username', 'admin')->first();

        Beneficiary::create([
            'first_name' => 'أحمد',
            'second_name' => 'محمد',
            'third_name' => 'سالم',
            'fourth_name' => 'الهاشمي',
            'id_number' => '123456789',
            'phone' => '0501234567',
            'birth_date' => '1990-01-10',
            'family_members' => 5,
            'area' => 'الرياض',
            'address' => 'حي التحلية، شارع الملك فهد',
            'status' => 'active',
            'created_by' => $admin->id,
        ]);
    }
}
