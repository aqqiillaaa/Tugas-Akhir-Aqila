<?php

namespace App\Controllers;

use App\Models\PenggunaModel;
use CodeIgniter\Controller;

class Auth extends Controller
{
    public function index()
    {
        if (session()->get('logged_in')) {
            return $this->redirectByRole();
        }
        return view('auth/login', ['title' => 'Login']);
    }

    public function login()
    {
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // 🔥 FIX TAMBAHAN (BIAR TIDAK NULL ERROR)
        if (!$email || !$password) {
            return redirect()->to('/login')
                ->with('error', 'Email dan password wajib diisi.');
        }

        $model = new PenggunaModel();

        // 🔥 FIX TAMBAHAN (SAFETY CHECK)
        if (!is_string($email)) {
            return redirect()->to('/login')
                ->with('error', 'Email tidak valid.');
        }

        $pengguna = $model->findByEmail($email);

        if (!$pengguna || !password_verify($password, $pengguna['password'])) {
            return redirect()->to('/login')
                ->with('error', 'Email atau password salah, atau akun tidak aktif.');
        }

        session()->set([
            'logged_in'  => true,
            'id'         => $pengguna['id'],
            'nama'       => $pengguna['nama'],
            'email'      => $pengguna['email'],
            'role'       => $pengguna['role'],
            'foto'       => $pengguna['foto'],
        ]);

        return $this->redirectByRole();
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Berhasil logout.');
    }

    private function redirectByRole()
    {
        $role = session()->get('role');
        return match ($role) {
            'admin'    => redirect()->to('/admin/dashboard'),
            'pelapor'  => redirect()->to('/pelapor/dashboard'),
            'teknisi'  => redirect()->to('/teknisi/dashboard'),
            default    => redirect()->to('/login'),
        };
    }
}