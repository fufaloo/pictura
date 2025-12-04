<?php

namespace App\Models;

class Post
{
    private int $id;
    private string $name;
    private string $description;
    private string $date;
    private string $imageType;
    private User $user;
    private int $likes;



    public function __construct(
        int $id,
        string $name,
        string $description,
        string $date,
        string $imageType,
    )
    {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
        $this->date = $date;
        $this->imageType = $imageType;
    }

    public function setUser(User $user): void
    {
        $this->user = $user;
    }
    private bool $isLiked;

    public function getUser(): User
    {
        return $this->user;
    }

    public function setIsLiked(bool $isLiked): void
    {
        $this->isLiked = $isLiked;
    }

    public function isLiked(): bool
    {
        return $this->isLiked;
    }

    public function setLikes(int $likes): void
    {
        $this->likes = $likes;
    }

    public function getLikes(): int
    {
        return $this->likes;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getDate(): string
    {
        return $this->date;
    }

    public function getImageType(): string
    {
        return $this->imageType;
    }

}