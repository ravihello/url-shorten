<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User ; 

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          DB::insert("
            INSERT INTO users
            (name,email,password,created_at,updated_at)
            VALUES
            (?,?,?,?,?)
        ",[
            'Super Admin',
            'superadmin@example.com',
            Hash::make('password123'),
            now(),
            now()
        ]);
        $user = User::where('email', 'superadmin@example.com')->first();
        $user->assignRole('SuperAdmin');
    }
}
