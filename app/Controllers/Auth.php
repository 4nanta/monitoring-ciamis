<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        // Kalau sudah login, tendang ke admin
        if (session()->get('logged_in')) {
            return redirect()->to('/admin');
        }
        return view('v_login'); // Nanti kita buat file view-nya
    }

    public function login_action()
{
    $model = new UserModel();
    
    // 1. Ambil data dari form login
    $username_input = $this->request->getPost('username');
    $password_input = $this->request->getPost('password');

    // 2. Cari user di database berdasarkan username
    $user_dari_db = $model->where('username', $username_input)->first();

    // 3. Cek apakah usernamenya ketemu?
    if ($user_dari_db) {
        
        // 4. Nah, ini dia fungsi saktinya! 
        // Kita bandingkan password inputan dengan password hash di DB
if (password_verify($password_input, $user_dari_db['password'])) {
    
    $sessionData = [
        'username'  => $user_dari_db['username'],
        'nama_user' => $user_dari_db['nama_lengkap'], // GANTI BAGIAN INI BIAR COCOK SAMA VIEW
        'role'      => $user_dari_db['role'],
        'logged_in' => true,
    ];
    session()->set($sessionData);
    
    return redirect()->to('/admin');


        } else {
            // JIKA PASSWORD SALAH
            return redirect()->back()->with('error', 'Waduh, passwordnya salah, Ngab!');
        }

    } else {
        // JIKA USERNAME TIDAK ADA
        return redirect()->back()->with('error', 'Username ini nggak terdaftar di sistem.');
    }
}
public function force_reset($username = 'admin') 
{
    $model = new \App\Models\UserModel();
    
    // Cek dulu user-nya ada gak di DB?
    $user = $model->where('username', $username)->first();
    
    if (!$user) {
        return "❌ Gagal: Username '$username' gak ketemu di database!";
    }

    $hashBaru = password_hash('user123', PASSWORD_DEFAULT);
    
    $model->where('username', $username)->set(['password' => $hashBaru])->update();
    
    return "✅ Password untuk <b>$username</b> berhasil di-reset jadi: <b>user123</b> <br> <a href='".base_url('login')."'>Balik Login</a>";
}
public function logout()
{
    // Hancurkan semua data session yang tadi kita set pas login
    session()->destroy();
    
    // Kirim pesan sukses dan balikkan ke halaman login
    return redirect()->to('/login')->with('error', 'Lo berhasil keluar. Sampai jumpa lagi, Ngab!');
}
}