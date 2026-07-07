<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('username', 'admin')->first();

        Notification::create([
            'user_id' => $admin->id,
            'type' => 'info',
            'title' => 'نظام جديد',
            'message' => 'تم إضافة مستفيد جديد إلى النظام.',
            'is_read' => false,
        ]);
    }
}
