<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeedApplication extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\admin::create([
   
        'name'=>'admin',
        'email'=>'admin@gmail.com',
        'phone'=>'0786979551',
         'picture'=>'pro.png',
        'password'=>Hash::make(12345),
        'email_verified'=>1,
        'status'=>'1',
    ]);

    }
}
