<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'first_name' => 'Andy',
                'last_name' => 'Méthion',
                'email' => 'andymethion@gmail.com',
                'password' => password_hash('Password1!', PASSWORD_DEFAULT),
            ],
            [
                'first_name' => 'Angelo',
                'last_name' => 'Salgueiro',
                'email' => 'angelosalgueiro20@gmail.com',
                'password' => password_hash('8S&79$8S4U#vN%', PASSWORD_DEFAULT),
            ],
            [
                'first_name' => 'Matys',
                'last_name' => 'Racape',
                'email' => 'matys.racape.pro@gmail.com',
                'password' => password_hash('LEGO1234!lego', PASSWORD_DEFAULT),
            ],
            [
                'first_name' => 'Pacôme',
                'last_name' => 'Moriceau--Moinard',
                'email' => 'pacome.mmd@gmail.com',
                'password' => password_hash('LEGO1234!lego', PASSWORD_DEFAULT),
            ],
        ];

        $this->db->table('users')->insertBatch($data);
    }
}
