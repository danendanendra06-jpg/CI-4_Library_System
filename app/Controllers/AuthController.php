<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        return view('auth/login', ['title' => 'Login - Library']);
    }

    public function auth()
    {
        $session = session();
        $model = new UserModel();
        $email = $this->request->getVar('email');
        $password = $this->request->getVar('password');
        
        $data = $model->where('email', $email)->first();
        
        if ($data) {
            $pass = $data['password'];
            $authenticatePassword = password_verify($password, $pass);
            if ($authenticatePassword) {
                $ses_data = [
                    'user_id' => $data['id'],
                    'username' => $data['username'],
                    'email' => $data['email'],
                    'role' => $data['role'],
                    'logged_in' => TRUE
                ];
                $session->set($ses_data);
                return redirect()->to('/dashboard');
            } else {
                $session->setFlashdata('msg', 'Password Salah');
                return redirect()->to('/login');
            }
        } else {
            $session->setFlashdata('msg', 'Email tidak ditemukan');
            return redirect()->to('/login');
        }
    }

    public function register()
    {
        return view('auth/register', ['title' => 'Daftar Akun - Library']);
    }

    public function store()
    {
        $rules = [
            'username' => 'required|min_length[3]|max_length[100]',
            'email'    => 'required|min_length[6]|max_length[100]|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]|max_length[200]',
            'confpassword' => 'matches[password]'
        ];

        if ($this->validate($rules)) {
            $model = new UserModel();
            $data = [
                'username' => $this->request->getVar('username'),
                'email'    => $this->request->getVar('email'),
                'password' => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT),
                'role'     => 'admin' // Default to admin as requested "hanya admin aja"
            ];
            $model->save($data);
            return redirect()->to('/login');
        } else {
            return view('auth/register', [
                'title' => 'Daftar Akun - Library',
                'validation' => $this->validator
            ]);
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    public function forgot_password()
    {
        return view('auth/forgot_password', ['title' => 'Lupa Password']);
    }

    public function reset_password_request()
    {
        // Simple implementation for now, just sets a flash message
        $email = $this->request->getVar('email');
        $model = new UserModel();
        $user = $model->where('email', $email)->first();
        
        if ($user) {
            // In a real app, send email with token
            session()->setFlashdata('msg', 'Link reset password telah dikirim ke email Anda (Simulasi)');
        } else {
            session()->setFlashdata('msg', 'Email tidak ditemukan');
        }
        return redirect()->to('/forgot-password');
    }
}
