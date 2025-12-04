<?php

namespace App\Kernel\Config;

use App\Kernel\Config\ConfigInterface;

class Config implements ConfigInterface
{

    public function get($key, $default = null): mixed
    {
        [$file, $key] = explode('.', $key);
        $configPath = APP_PATH . '/config/' . $file . '.php';
        if (!file_exists($configPath)) {
            return $default;
        }
        $config = require $configPath;
        if (!isset($config[$key])) {
            return $default;
        }
        return $config[$key];
    }
}