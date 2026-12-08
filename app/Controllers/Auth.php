<?php

namespace App\Controllers;

use App\Models\AdminModel;

class Auth extends BaseController
{
    protected $adminModel;

    public function __construct()
    {
        $this->adminModel = new AdminModel();
    }

    // Menampilkan halaman login
    public function index()
    {
        // Jika sudah login, arahkan ke dashboard
        if (session()->get('isLoggedIn')) {
            return redirect()->to(base_url('dashboard'));
        }

        return view('auth/login');
    }

    // Memproses login admin
    public function login()
    {
        $username = trim($this->request->getPost('username'));
        $password = $this->request->getPost('password');

        // Validasi input
        if (empty($username) || empty($password)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Username dan password wajib diisi.');
        }

        // Mencari admin berdasarkan username
        $admin = $this->adminModel
            ->where('username', $username)
            ->first();

        // Memeriksa username dan password
        if (!$admin || !password_verify($password, $admin['password'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Username atau password salah.');
        }

        // Memperbarui session ID
        session()->regenerate(true);

        // Menyimpan informasi admin ke session
        session()->set([
            'admin_id'   => $admin['id'],
            'admin_nama' => $admin['nama'],
            'username'   => $admin['username'],
            'isLoggedIn' => true
        ]);

        // Mengarahkan ke dashboard
        return redirect()->to(base_url('dashboard'))
            ->with('success', 'Login berhasil. Selamat datang!');
    }

    // Proses logout
    public function logout()
    {
        session()->destroy();

        return redirect()->to(base_url('login'))
            ->with('success', 'Anda berhasil logout.');
    }
}
