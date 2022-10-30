<?php

use Illuminate\Database\Seeder;

class SuperAdminSeeder extends Seeder
{
	/**
	 * Seed the application's database.
	 *
	 * @return void
	 */
	public function run()
	{
//         $this->call(UserSeeder::class);
        $email = env('SUPERADMIN_SEED_EMAIL', 'admin@example.com');
        $password = env('SUPERADMIN_SEED_PASSWORD');

        if ($password && !App\Models\User::getOneBy('email', $email)) {
            $admin = [
                'first_name' => 'Admin',
                'last_name' => 'Super',
                'email' => $email,
                'role' => App\Models\User::ROLE_SUPER_USER,
                'password' => $password,
            ];
            \App\Repositories\UserRepository::register($admin);
        }
	}
}
