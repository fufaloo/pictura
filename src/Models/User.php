<?php

namespace App\Models;

class User
{
    private int $id;
    private string $name;
    private string $avatarType;

    public function __construct(
        int $id,
        string $name,
        string $avatarType
    )
    {
        $this->id = $id;
        $this->name = $name;
        $this->avatarType = $avatarType;
    }

    public function getAvatarType(): string
    {
        return $this->avatarType;
    }
    public function setAvatarType(string $imageType): void
    {
        $this->avatarType = $imageType;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }
}