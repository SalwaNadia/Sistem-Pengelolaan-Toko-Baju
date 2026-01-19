<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $user = new User;
        $user ->name = "Nadia";
        $user -> email = "nadia@gmail.com";//ganti pake emailmu
        $user -> password = bcrypt("12345");//passwordnya 
        $user ->phone = "085643847112";
        $user ->alamat = "Yogyakarta";
        $user ->role = "admin";//kita akan membuat akun atau users in dengan role admin
        $user->save();
    }

}
