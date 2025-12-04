<?php

namespace App\Kernel\Auth;

interface AuthInterface
{
    public function attempt(string $login, string $password): bool;
    public function logout(): void;
    public function check(): bool;
    public function getUser(): ?User;

    public function tableName(): string;
    public function emailField(): string;
    public function nameField(): string;

    public function passwordField(): string;
    public function isCurrentUser($id): bool;
    public function isAdmin(): bool;
    public function idField(): string;
}