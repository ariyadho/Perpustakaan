<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class AuthController extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectBasedOnRole(session()->get('role'));
        }

        return view('auth/login', ['title' => 'Masuk Perpustakaan']);
    }

    public function attemptLogin()
    {
        $username = trim($this->request->getPost('username'));
        $password = $this->request->getPost('password');

        $user = $this->db->table('users')
            ->where('username', $username)
            ->get()
            ->getRowArray();

        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Username atau kata sandi salah!');
        }

        if ($user['is_active'] != 1) {
            return redirect()->back()->with('error', 'Akun Anda sedang dinonaktifkan oleh Admin.');
        }

        session()->set([
            'user_id'       => $user['id'],
            'nama_lengkap'  => $user['nama_lengkap'],
            'username'      => $user['username'],
            'role'          => $user['role'],
            'kategori_user' => $user['kategori_user'],
            'isLoggedIn'    => true,
        ]);

        return $this->redirectBasedOnRole($user['role']);
    }

    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        return view('auth/register', ['title' => 'Daftar Anggota Baru']);
    }

    public function attemptRegister()
    {
        $rules = [
            'nama_lengkap'  => 'required|min_length[3]|max_length[150]',
            'username'      => 'required|alpha_numeric|min_length[4]|max_length[50]|is_unique[users.username]',
            'kategori_user' => 'required|in_list[SD/MI,SMP,SMA,Umum]',
            'password'      => 'required|min_length[5]',
        ];

        $messages = [
            'username' => [
                'is_unique'     => 'Username ini sudah dipakai temanmu, coba pilih username lain ya!',
                'alpha_numeric' => 'Username hanya boleh berisi huruf dan angka tanpa spasi.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->db->table('users')->insert([
            'nama_lengkap'  => esc($this->request->getPost('nama_lengkap')),
            'username'      => strtolower(trim($this->request->getPost('username'))),
            'password'      => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'          => 'user',
            'kategori_user' => $this->request->getPost('kategori_user'),
            'is_active'     => 1,
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/login')->with('success', 'Hore! Pendaftaran berhasil. Silakan masuk untuk membaca buku sepuasnya!');
    }

    public function logout()
    {
        // Catat aktivitas sebelum sesi dihancurkan (opsional jika log_helper aktif)
        if (function_exists('catat_aktivitas') && session()->get('isLoggedIn')) {
            catat_aktivitas('Logout', 'Keluar dari sistem.');
        }

        // 1. Hapus seluruh data sesi di memori dan hancurkan file session di server
        $session = session();
        $session->destroy();

        // 2. Hapus cookie session dari browser pengguna
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        // 3. Mulai sesi baru yang bersih khusus untuk mengirim pesan flashdata
        session()->start();
        session()->regenerate(true);

        return redirect()->to('/login')->with('success', 'Anda telah berhasil keluar dari sistem.');
    }

    private function redirectBasedOnRole(string $role)
    {
        if (in_array($role, ['superadmin', 'admin'])) {
            return redirect()->to('/admin/dashboard');
        }
        return redirect()->to('/member/dashboard');
    }
}