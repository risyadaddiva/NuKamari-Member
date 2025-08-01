<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Member;

class Memberseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $members = [
            [
                'nama' => 'ricad',
                'email' => 'risyadaddiva@gmail.com',
                'no_telepon' => '1234567890',
            ],
            // Add more members as needed
            [
                'nama' => 'akbar',
                'email' => 'akbar@gmail.com',
                'no_telepon' => '0987654321',
            ]
        ];

        Member::insert($members);
            
    }
}
