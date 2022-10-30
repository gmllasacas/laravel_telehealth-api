<?php

use Illuminate\Database\Seeder;

class IntegratorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $email = env('INTEGRATOR_SEED_EMAIL');
        $password = env('INTEGRATOR_SEED_PASSWORD');

        if ($email && $password && !App\Models\User::getOneBy('email', $email)) {
            $admin = [
                'first_name' => 'Default',
                'last_name' => 'Integrator',
                'email' => $email,
                'role' => App\Models\User::ROLE_INTEGRATOR,
                'password' => $password,
            ];
            \App\Repositories\UserRepository::register($admin);
        }
    }
}
