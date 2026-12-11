<?php

namespace App\Controllers;

use Config\Database;

class LoginController extends BaseController
{
    public function index()
    {
        return view('login');
    }

    public function authenticate()
    {
        $email = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        if ($email === '' || $password === '') {
            return redirect()->to(site_url('login'))
                ->with('error', 'Please enter your email and password.');
        }

        $db = Database::connect();

        $user = $db->table('users')
            ->where('email', $email)
            ->get()
            ->getRowArray();

        if (!$user) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Invalid email or password.');
        }

        $storedPassword = (string) $user['password'];

        $isHashed = password_get_info($storedPassword)['algo'] !== null;

        if ($isHashed) {
            $validPassword = password_verify($password, $storedPassword);
        } else {
            $validPassword = hash_equals($storedPassword, $password);
        }

        if (!$validPassword) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Invalid email or password.');
        }

        if (!$isHashed) {
            $db->table('users')
                ->where('id', $user['id'])
                ->update([
                    'password' => password_hash($password, PASSWORD_DEFAULT)
                ]);
        }

        session()->regenerate();

        session()->set([
            'user_id' => $user['id'],
            'username' => $user['username'],
            'logged_in' => true
        ]);

        return redirect()->to(site_url('admin'));
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to(site_url('login'));
    }
}
