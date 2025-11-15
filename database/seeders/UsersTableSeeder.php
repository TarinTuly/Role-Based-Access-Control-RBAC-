<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {

        $users=[

            [
                'name'=>'Tork User',
                'email'=>'user@thetork.com',
                'password'=>'password',
            ]


        ];

        foreach($users as $index => $user){

            DB::table('users')->insert([
                'name' => $user['name'],
                'email' => $user['email'],
                'password' => Hash::make($user['password'])
            ]);

        }
        

        
        
        
        
    }
}