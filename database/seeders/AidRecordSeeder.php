<?php

namespace Database\Seeders;

use App\Models\AidRecord;
use App\Models\AidType;
use App\Models\Beneficiary;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AidRecordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('username', 'admin')->first();
        $beneficiary = Beneficiary::first();
        $aidType = AidType::where('name', 'مونة غذائية')->first();

        AidRecord::create([
            'beneficiary_id' => $beneficiary->id,
            'aid_type_id' => $aidType->id,
            'user_id' => $admin->id,
            'quantity' => 1,
            'date' => now()->toDateString(),
            'location' => 'مركز حي الأندلس',
            'notes' => 'تم التسليم بنجاح',
            'receipt_generated' => true,
        ]);
    }
}
