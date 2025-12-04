<?php

namespace App\Controllers;

use App\Kernel\Controller\Controller;

class WelcomeController extends Controller
{
    public function index(): void
    {
        $this->view('welcome');
    }
}