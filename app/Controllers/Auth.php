<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Auth as Auth_Model;

class Auth extends BaseController
{
    protected $request;
    protected $auth_model;

    public function __construct()
    {
        $this->request = \Config\Services::request();
        $this->auth_model = new Auth_Model();
    }

   public function index()
{   
    $session = session();

    $data = [];
    $data['page_title'] = "Login";
    $data['data'] = $this->request;
    $data['session'] = $session;

    if ($this->request->getMethod() === 'post') {
        $user = $this->auth_model
            ->where('email', $this->request->getPost('email'))
            ->first();

        if ($user) {
            if (password_verify($this->request->getPost('password'), $user['password'])) {
                if ($user['status'] == 0) {
                    $session->setFlashdata('error', 'Your Account is not yet validated.');
                } elseif ($user['status'] == 2) {
                    $session->setFlashdata('error', 'Your Account has been banned.');
                } elseif ($user['status'] == 1) {
                    // Set session
                    foreach ($user as $k => $v) {
                        $session->set('login_' . $k, $v);
                    }

                    // ✅ Update last_login timestamp
                    $this->auth_model->update($user['id'], [
                        'last_login' => date('Y-m-d H:i:s')
                    ]);

                    return redirect()->to('/Main');
                } else {
                    $session->setFlashdata('error', 'User Account Status invalid.');
                }
            } else {
                $session->setFlashdata('error', 'Incorrect Password');
            }
        } else {
            $session->setFlashdata('error', 'Incorrect Email or Password');
        }
    }

    return view('auth/login', $data);
}

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/Auth/index');
    }

    public function register()
    {
        $session = session();

        $data = [];
        $data['session'] = $session;
        $data['data'] = $this->request;
        $data['page_title'] = "Registration";

        if ($this->request->getMethod() === 'post') {
            $name = $this->request->getPost('name');
            $email = $this->request->getPost('email');
            $password = $this->request->getPost('password');
            $cpassword = $this->request->getPost('cpassword');

            if ($this->auth_model->where('email', $email)->countAllResults() > 0) {
                $session->setFlashdata('error', 'Email is already taken.');
            } elseif ($password !== $cpassword) {
                $session->setFlashdata('error', 'Password do not match.');
            } else {
                $idata = [
                    'name'     => $name,
                    'email'    => $email,
                    'password' => password_hash($password, PASSWORD_DEFAULT),
                    'status'   => 0,
                    'type'     => 2
                ];

                if ($this->auth_model->save($idata)) {
                    $session->setFlashdata('success', 'Your Account has been registered successfully.');
                    return redirect()->to('Auth');
                }
            }
        }

        return view('auth/register', $data);
    }

    public function update_user()
    {
        $session = session();

        if ($this->request->getMethod() === 'post') {
            extract($this->request->getPost());

            if (!password_verify($current_password, $session->login_password)) {
                $session->setFlashdata('error', "Current Password is Incorrect.");
            } elseif ($password !== $cpassword) {
                $session->setFlashdata('error', "Password does not match.");
            } else {
                $udata = [
                    'name'  => $name,
                    'email' => $email
                ];

                if (!empty($password)) {
                    $udata['password'] = password_hash($password, PASSWORD_DEFAULT);
                }

                if ($this->auth_model->where('id', $session->login_id)->set($udata)->update()) {
                    $session->setFlashdata('success', "Your Account has been updated successfully.");

                    $user = $this->auth_model->where('id', $session->login_id)->first();
                    foreach ($user as $k => $v) {
                        $session->set('login_' . $k, $v);
                    }

                    return redirect()->to('update_user');
                } else {
                    $session->setFlashdata('error', "Your Account has failed to update.");
                }
            }
        }

        $data = [];
        $data['session'] = $session;
        $data['page_title'] = "Users";
        $data['user'] = $this->auth_model->where('id', $session->login_id)->first();

        return view('pages/users/update_account', $data);
    }
}
