<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class AuthController extends BaseController
{
    public function loginForm(): string
    {
        return view('auth/login', ['title' => 'Masuk - KIT/CHEN']);
    }

    public function login(): RedirectResponse
    {
        $identity = trim((string) $this->request->getPost('identity'));
        $password = (string) $this->request->getPost('password');

        if ($identity === '' || $password === '') {
            return redirect()->back()->withInput()->with('error', 'Username/email dan kata sandi wajib diisi.');
        }

        $userModel = new UserModel();
        $user = $userModel->findByIdentity($identity);

        if (! $user || ! password_verify($password, (string) $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Username/email atau kata sandi salah.');
        }

        $this->session->set('user', [
            'id' => (int) $user['id'],
            'username' => (string) ($user['username'] ?? ''),
            'name' => (string) $user['nama_lengkap'],
            'email' => (string) $user['email'],
            'phone' => (string) $user['no_telepon'],
            'business' => (string) ($user['nama_bisnis'] ?? ''),
            'address' => (string) ($user['alamat_pengiriman'] ?? ''),
            'role' => (string) ($user['role'] ?? 'customer'),
        ]);

        if (($user['role'] ?? 'customer') === 'admin') {
            return redirect()->to('/admin')->with('success', 'Selamat datang di Panel Admin, ' . $user['nama_lengkap'] . '!');
        }

        return redirect()->to('/')->with('success', 'Selamat datang, ' . $user['nama_lengkap'] . '!');
    }

    public function registerForm(): string
    {
        return view('auth/register', ['title' => 'Daftar Akun - KIT/CHEN']);
    }

    public function register(): RedirectResponse
    {
        $name = trim((string) $this->request->getPost('nama_lengkap'));
        $contact = trim((string) $this->request->getPost('kontak'));
        $password = (string) $this->request->getPost('password');
        $confirm = (string) $this->request->getPost('password_confirm');

        if ($name === '' || $contact === '' || strlen($password) < 8) {
            return redirect()->back()->withInput()->with('error', 'Lengkapi data dan pastikan kata sandi minimal 8 karakter.');
        }

        if ($password !== $confirm) {
            return redirect()->back()->withInput()->with('error', 'Konfirmasi kata sandi tidak cocok.');
        }

        $userModel = new UserModel();
        if ($userModel->findByIdentity($contact)) {
            return redirect()->back()->withInput()->with('error', 'Email atau nomor telepon sudah terdaftar.');
        }

        $isEmail = str_contains($contact, '@');
        $username = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $name)) . random_int(10, 99);

        $userId = $userModel->insert([
            'username' => $username,
            'nama_lengkap' => $name,
            'nama_bisnis' => 'Dapur ' . $name,
            'email' => $isEmail ? $contact : $username . '@kitchen.id',
            'no_telepon' => $isEmail ? '-' : $contact,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role' => 'customer',
            'alamat_pengiriman' => 'Belum diatur',
        ]);

        $this->session->set('user', [
            'id' => (int) $userId,
            'username' => $username,
            'name' => $name,
            'email' => $isEmail ? $contact : $username . '@kitchen.id',
            'phone' => $isEmail ? '-' : $contact,
            'business' => 'Dapur ' . $name,
            'address' => 'Belum diatur',
            'role' => 'customer',
        ]);

        return redirect()->to('/')->with('success', 'Akun berhasil dibuat. Selamat berbelanja!');
    }

    public function logout(): RedirectResponse
    {
        $this->session->remove('user');
        return redirect()->to('/login')->with('success', 'Anda telah keluar dari akun.');
    }

    public function profile(): string|RedirectResponse
    {
        $sessionUser = $this->session->get('user');
        if (! $sessionUser) {
            return redirect()->to('/login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $orderCount = (new OrderModel())->where('user_id', (int) $sessionUser['id'])->countAllResults();

        return $this->render('pages/profil_bisnis', [
            'title' => 'Profil Akun - KIT/CHEN',
            'active_menu' => 'profil',
            'user' => $sessionUser,
            'orderCount' => $orderCount,
        ]);
    }

    public function updateProfile(): RedirectResponse
    {
        $sessionUser = $this->session->get('user');
        if (! $sessionUser) {
            return redirect()->to('/login');
        }

        $name = trim((string) $this->request->getPost('name')) ?: $sessionUser['name'];
        $email = trim((string) $this->request->getPost('email')) ?: $sessionUser['email'];
        $phone = trim((string) $this->request->getPost('phone')) ?: $sessionUser['phone'];
        $business = trim((string) $this->request->getPost('business')) ?: $sessionUser['business'];
        $address = trim((string) $this->request->getPost('address')) ?: $sessionUser['address'];

        (new UserModel())->update((int) $sessionUser['id'], [
            'nama_lengkap' => $name,
            'email' => $email,
            'no_telepon' => $phone,
            'nama_bisnis' => $business,
            'alamat_pengiriman' => $address,
        ]);

        $sessionUser['name'] = $name;
        $sessionUser['email'] = $email;
        $sessionUser['phone'] = $phone;
        $sessionUser['business'] = $business;
        $sessionUser['address'] = $address;
        $this->session->set('user', $sessionUser);

        return redirect()->to('/profil')->with('success', 'Profil berhasil diperbarui.');
    }
}
