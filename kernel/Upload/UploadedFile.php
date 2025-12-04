<?php

namespace App\Kernel\Upload;

use App\Kernel\Upload\UploadedFileInterface;

class UploadedFile implements UploadedFileInterface
{

    public function __construct(
        private string $name,
        private string $type,
        private string $tmpName,
        private int $error,
        private int $size,
    )
    {
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function move(string $path, string $fileName = "original"): string|false
    {
        $storagePath = APP_PATH."/public/storage/".$path;
        if (!is_dir($storagePath)) {
            mkdir($storagePath, 0777, true);
        }

        $fileName = $fileName.".".$this->getExtension();

        $filePath = $storagePath."/".$fileName;

        if (move_uploaded_file($this->tmpName, $filePath)) {
            return $path."/".$fileName;
        }

        return false;

    }

    public function getExtension(): string
    {
        return pathinfo($this->name, PATHINFO_EXTENSION);
    }
}