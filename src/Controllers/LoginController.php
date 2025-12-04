<?php

namespace App\Controllers;

use App\Kernel\Controller\Controller;

class LoginController extends Controller
{
    public function index(): void
    {
        $this->view('login');
    }

    public function login()
    {
        $email = $this->getRequest()->getInput('email');
        $password = $this->getRequest()->getInput('password');

        if($this->getAuth()->attempt($email, $password)){
            $this->redirect('home');
        } else {
            $this->getSession()->set('login_error', 'Неверный логин или пароль');
            foreach ($this->getRequest()->post as $field => $value) {
                $this->getSession()->set($field."_value", $value);
            }
            $this->redirect('login');
        }
    }

    public function logout()
    {
        $this->getAuth()->logout();

        $this->redirect('login');
    }
}