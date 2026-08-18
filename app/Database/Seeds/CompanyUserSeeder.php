<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CompanyUserSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        $testEmail = 'technova@devhire.com';
        $testPassword = 'Company@123';

        // Check if company user already exists
        $user = $db->table('users')->where('email', $testEmail)->get()->getRowArray();

        if (! $user) {
            $db->table('users')->insert([
                'name'       => 'TechNova HR',
                'email'      => $testEmail,
                'password'   => password_hash($testPassword, PASSWORD_DEFAULT),
                'role'       => 'company',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            $userId = $db->insertID();
        } else {
            $userId = $user['id'];
        }

        // Reassign TechNova Solutions to the new company user
        $company = $db->table('companies')->where('company_name', 'TechNova Solutions')->get()->getRowArray();

        if ($company) {
            $db->table('companies')->where('id', $company['id'])->update([
                'user_id'    => $userId,
                'status'     => 'Pending',
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            // Update associated jobs to point to the new company user
            $db->table('jobs')->where('company_id', $company['id'])->update([
                'user_id'    => $userId,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }
}
