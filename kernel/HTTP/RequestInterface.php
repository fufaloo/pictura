<?php

namespace App\Kernel\HTTP;

use App\Kernel\Upload\UploadedFileInterface;
use App\Kernel\Validator\ValidatorInterface;

interface RequestInterface
{
    public static function createFromGlobals(): static;
    public function getUri(): string;
    public function getMethod(): string;
    public function getInput(string $key, $default = null): mixed;
    public function setValidator(ValidatorInterface $validator): void;
    public function validate(array $rules): bool;
    public function getErrors(): array;
    public function getFile(string $key): ?UploadedFileInterface;


}