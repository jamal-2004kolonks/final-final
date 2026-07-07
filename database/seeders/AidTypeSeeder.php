<?php

namespace Database\Seeders;

use App\Models\AidType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AidTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AidType::insert([
            ['name' => 'مونة غذائية', 'description' => 'مساعدات غذائية للأسر', 'unit' => 'سلة'],
            ['name' => 'دعم نقدي', 'description' => 'دعم مالي مباشر', 'unit' => 'ريال'],
            ['name' => 'ملابس', 'description' => 'طرود ملابس وأحذية', 'unit' => 'طرد'],
        ]);
    }
}
