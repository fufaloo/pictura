<?php

namespace App\Kernel\Upload;

interface UploadedFileInterface
{
    public function move(string $path, string $fileName = "original"): string|false;

    public function getExtension(): string;
    public function getName(): string;
}