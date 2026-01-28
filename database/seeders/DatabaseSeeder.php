<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Property;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin user
        User::firstOrCreate(
            ['email' => 'admin@immobilier.bj'],
            [
                'name' => 'Admin Immobilier',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+229 00000000',
            ]
        );

        // Owner/Agent user
        $owner = User::firstOrCreate(
            ['email' => 'jean@example.com'],
            [
                'name' => 'Jean Propriétaire',
                'password' => Hash::make('password'),
                'role' => 'owner',
                'phone' => '+229 97000000',
            ]
        );

        // Call separate seeders
        $this->call([
            PropertySeeder::class,
        ]);

        /* Old samples commented out
        // Sample Property 1
        $p1 = Property::create([ ... ]);
        ...
        */
    }
}
