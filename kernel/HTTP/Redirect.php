<?php

namespace App\Kernel\HTTP;

class Redirect implements RedirectInterface
{
    public function to($url)
    {
        header('Location: '.$url);
        exit;
    }
}