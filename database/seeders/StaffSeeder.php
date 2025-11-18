<?php

namespace Database\Seeders;

use App\Models\Staff;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StaffSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Staff::create([
            "emri" => "Arben",
            "mbiemri" => "Krasniqi",
            "email" => "Arben@example.com",
            "pozita" => "IT Support",
        ]);
    }
}
