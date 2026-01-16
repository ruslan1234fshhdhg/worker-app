<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\Worker;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Profile::factory(20)->create();
    }
}
