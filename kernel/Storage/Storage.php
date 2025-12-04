<?php

namespace App\Kernel\Storage;

use App\Kernel\Config\ConfigInterface;
use App\Kernel\Storage\StorageInterface;

class Storage implements StorageInterface
{
    public function __construct(
        private ConfigInterface $config,
    )
    {
    }

    public function url(string $path): string
    {
        $siteUrl = $this->config->get('app.url');
        $url = "$siteUrl/storage/$path";
        if (file_exists($this->storagePath($path))) {
            return $url;
        } else {
            return "$siteUrl/storage/blank.png";
        }
    }

    public function get(string $path): string
    {
        return file_get_contents($this->storagePath($path));
    }


    private function storagePath(string $path)
    {
        return APP_PATH."/public/storage/$path";
    }
}