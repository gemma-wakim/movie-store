<?php

use App\Genre;
use App\Country;
use App\User;
use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user=User::create([
            'name'=>'Super Admin',
            'email'=>'admin@movies.com',
            'password'=>bcrypt('admin'),
        ]);
        $user->attachRole('super_admin');

        $user2=User::create([
            'name'=>'Admin',
            'email'=>'user@movies.com',
            'password'=>bcrypt('user'),
        ]);
        $user2->attachRole('user');


        
    }
}
