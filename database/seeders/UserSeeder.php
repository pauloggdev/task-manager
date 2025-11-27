<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserPermissions;
use Illuminate\Database\Seeder;
use Faker\Generator as Faker;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(Faker $faker): void
    {
        $user = User::create(
            [
                'uuid' => Str::uuid()->toString(),
                'name' => $faker->name,
                'email' => $faker->unique()->safeEmail,
                'telefone'   => $faker->unique()->numerify('9#######'),
                'funcao'   => 'super_admin',
                'email_verified_at' => now(),
                'password' => Hash::make('123'),
                'remember_token' => Str::random(10),
                'created_at' => now()
            ]
        );
        UserPermissions::create(['user_id' => $user->id, 'permission_id' => 1]);
        UserPermissions::create(['user_id' => $user->id, 'permission_id' => 2]);
        UserPermissions::create(['user_id' => $user->id, 'permission_id' => 3]);
        UserPermissions::create(['user_id' => $user->id, 'permission_id' => 4]);
    }
}
