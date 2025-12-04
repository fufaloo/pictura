<?php

namespace App\Models;

use JsonSerializable;

class Comment
{
    private int $id;
    private User $user;
    private string $text;
    private string $date;


    public function __construct(
        int $id,
        user $user,
        string $text,
        string $date
    )
    {
        $this->id = $id;
        $this->user = $user;
        $this->text = $text;
        $this->date = $date;
    }

    public function getId(): int
    {
        return $this->id;
    }


    public function getUser(): User
    {
        return $this->user;
    }

    public function getText(): string
    {
        return $this->text;
    }

    public function getDate(): string
    {
        return $this->date;
    }

}