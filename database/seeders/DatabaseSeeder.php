<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Warung;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->isLocal()) {
            return;
        }

        $warung = Warung::firstOrCreate(
            ['slug' => 'warung-demo'],
            ['nama' => 'Warung Demo'],
        );

        $akun = [
            ['Admin Demo', 'admin@warungstock.test', 'admin'],
            ['Kasir Demo', 'kasir@warungstock.test', 'kasir'],
        ];

        foreach ($akun as [$name, $email, $role]) {
            User::firstOrNew(['email' => $email])
                ->forceFill([
                    'name' => $name,
                    'password' => 'password',
                    'warung_id' => $warung->id,
                    'role' => $role,
                ])
                ->save();
        }
    }
}
