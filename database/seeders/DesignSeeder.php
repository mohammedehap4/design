<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Design;
class DesignSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 
        // إنشاء 50 تصميم، كل واحد مرتبط بتصنيف خاص به
      Design::factory(50)->create();
    }
}
