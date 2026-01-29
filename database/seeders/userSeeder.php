<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

use function Laravel\Prompts\password;

class userSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name'=>'adilson Meira',
                'username'=>'armeira',
                'email'=>'adilsonm828@gmail.com',
                'role'=>'admin',
                'status'=>'active',
                'password'=>bcrypt('password')
            ],
              [
                'name'=>'Mayko Silveira',
                'username'=>'armeira1',
                'email'=>'adilsonm8281@gmail.com',
                'role'=>'vendor',
                'status'=>'active',
                'password'=>bcrypt('password')
            ],
              [
                'name'=>'José Silveira',
                'username'=>'armeira2',
                'email'=>'adilsonm8282@gmail.com',
                'role'=>'user',
                'status'=>'active',
                'password'=>bcrypt('password')
            ],
        ]);
    }
}
