<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SuperAdminSeeder extends Seeder
{
    public function run()
    {
        $username = env('SUPERADMIN_USERNAME', 'superadmin');
        $password = env('SUPERADMIN_PASSWORD', 'admin123');
        $nama     = env('SUPERADMIN_NAME', 'Super Admin');

        // Cek agar tidak duplikat jika seeder dijalankan ulang
        $exists = $this->db->table('users')->where('username', $username)->get()->getRow();

        if (! $exists) {
            $this->db->table('users')->insert([
                'nama_lengkap'  => $nama,
                'username'      => $username,
                'password'      => password_hash($password, PASSWORD_DEFAULT),
                'role'          => 'superadmin',
                'kategori_user' => 'Umum',
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ]);
        }
    }
}