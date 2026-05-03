<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Créer un admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@portail-sage.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        // Créer un client de test (lié à un client Sage)
        // Remplacer 'C00001' par un vrai CT_Num de votre base Sage
        User::create([
            'name' => 'Client Test',
            'email' => 'client@test.com',
            'password' => Hash::make('client123'),
            'sage_client_id' => 'C00001', // À remplacer par un vrai CT_Num
            'role' => 'client',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $this->command->info('✅ Utilisateurs créés avec succès !');
        $this->command->info('📧 Admin: admin@portail-sage.com / admin123');
        $this->command->info('📧 Client: client@test.com / client123');
    }
}
