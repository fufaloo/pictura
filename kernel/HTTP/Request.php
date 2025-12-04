<?php

namespace App\Kernel\HTTP;


use App\Kernel\Upload\UploadedFile;
use App\Kernel\Upload\UploadedFileInterface;
use App\Kernel\Validator\ValidatorInterface;

class Request implements RequestInterface
{
    private ValidatorInterface $validator;


    public function __construct(
      public readonly array $get,
      public readonly array $post,
      public readonly array $server,
      public readonly array $files,
      public readonly array $cookie,
    ){
    }

    public static function createFromGlobals(): static
    {
        return new static($_GET, $_POST, $_SERVER, $_FILES, $_COOKIE);
    }

    public function getUri(): string
    {
        return strtok($this->server['REQUEST_URI'], '?');
    }
    public function getMethod(): string
    {
        return $this->server['REQUEST_METHOD'];
    }

    public function getInput(string $key, $default = null): mixed
    {
        if (isset($this->post[$key])) {
            return $this->post[$key];
        } elseif (isset($this->get[$key])) {
            return $this->get[$key];
        } else {
            return $default;
        }
    }

    public function setValidator(ValidatorInterface $validator): void
    {
        $this->validator = $validator;
    }

    public function validate(array $rules): bool
    {
        $data = [];
        foreach ($rules as $field => $rule) {
            $data[$field] = $this->getInput($field);
        }
        return $this->validator->validate($data, $rules);
    }

    public function getErrors(): array
    {
        return $this->validator->getErrors();
    }

    public function getFile(string $key): ?UploadedFileInterface
    {
        if (!isset($this->files[$key])) {
            return null;
        }
        return new UploadedFile(
            $this->files[$key]['name'],
            $this->files[$key]['type'],
            $this->files[$key]['tmp_name'],
            $this->files[$key]['error'],
            $this->files[$key]['size'],
        );
    }
}