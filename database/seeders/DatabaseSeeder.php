<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $users = [
            [
                'name'=>'Admin Budi',
                'email'=>'anjaytun2006@gmail.com',
                'jabatan'=> "OWNER",
                'type'=>1,
                'password'=> bcrypt('123456'),
            ],
            [
                'name'=>'Admin Alhif',
                'email'=>'nickyalief7@gmail.com',
                'jabatan'=> "OWNER",
                'type'=>1,
                'password'=> bcrypt('123456'),
            ]
        ];

        foreach ($users as $key => $user) {
            User::create($user);
        }
    }
}
