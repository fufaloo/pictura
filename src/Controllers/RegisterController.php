<?php

namespace App\Controllers;

use App\Kernel\Controller\Controller;

class RegisterController extends Controller
{
    public function index(): void
    {
        $this->view('register');
    }


    public function register()
    {

        $validation = $this->getRequest()->validate([
            'name' => ['required', 'min:4', 'max:30'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'min:8', 'max:255'],
        ]);


        if (!$validation || $this->getRequest()->getInput('password')!=$this->getRequest()->getInput('passwordCopy')) {
            foreach ($this->getRequest()->getErrors() as $field => $errors) {
                $this->getSession()->set($field."_errors", $errors);
            }
            foreach ($this->getRequest()->post as $field => $value) {
                $this->getSession()->set($field."_value", $value);
            }
            if ($this->getRequest()->getInput('password')!=$this->getRequest()->getInput('passwordCopy')){
                $this->getSession()->set("passwordCopy_errors", 'Пароли не совпадают');
            }
            $this->redirect('/register');
        }

        $id = $this->getDatabase()->insert('users',[
            'name_user' => $this->getRequest()->getInput('name'),
            'email_user' => $this->getRequest()->getInput('email'),
            'password_user' => password_hash($this->getRequest()->getInput('password'), PASSWORD_DEFAULT),
        ]);

        if ($id){
            $this->redirect('login');
        } else {
            $this->getSession()->set("passwordCopy_errors", 'Регистрация не удалась');
            $this->redirect('/register');
        }

    }
}