<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function index()
    {
        $session = session();
        helper('cookie');

        if ($session->get('logged_in')) {
            return redirect()->to('admin');
        }

        if (get_cookie('remember_admin')) {
            $db = \Config\Database::connect();
            $username = get_cookie('remember_admin');
            
            $admin = $db->table('admin')->where('username', $username)->get()->getRowArray();
            
            if ($admin) {
                $ses_data = [
                    'id'         => $admin['id'],
                    'username'   => $admin['username'],
                    'nama_admin' => $admin['nama_admin'],
                    'logged_in'  => TRUE
                ];
                $session->set($ses_data);
                return redirect()->to('admin');
            }
        }

        return view('admin/login');
    }

    public function process()
    {
        $session = session();
        $db = \Config\Database::connect();
        helper('cookie'); // Panggil helper cookie
        
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $remember = $this->request->getPost('remember');

        $admin = $db->table('admin')->where('username', $username)->get()->getRowArray();

        if ($admin) {
            if (password_verify($password, $admin['password'])) {
                $ses_data = [
                    'id'         => $admin['id'],
                    'username'   => $admin['username'],
                    'nama_admin' => $admin['nama_admin'],
                    'logged_in'  => TRUE
                ];
                $session->set($ses_data);

                if ($remember) {
                    set_cookie('remember_admin', $admin['username'], 2592000);
                }
                
                return redirect()->to('admin');
            } else {
                $session->setFlashdata('error', 'Password yang Anda masukkan salah!');
                return redirect()->to('auth');
            }
        } else {
            $session->setFlashdata('error', 'Username tidak ditemukan!');
            return redirect()->to('auth');
        }
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        
        helper('cookie');
        delete_cookie('remember_admin'); 
        
        return redirect()->to('auth');
    }
}