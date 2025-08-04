<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

    //     User::insert([
    //         "name"=>Str::random(5),
    //         "email"=>"thisiseamil@gmail.com",
    //         "password"=>Str::random(8)
    // ]);
    User::factory()->count(10)->create();
    }
}
