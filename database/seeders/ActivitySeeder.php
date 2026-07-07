<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ActivitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('username', 'admin')->first();

        Activity::create([
            'user_id' => $admin->id,
            'action' => 'إنشاء مستفيد',
            'details' => 'تم إنشاء سجل مستفيد جديد برقم الهوية 123456789',
        ]);
    }
}
