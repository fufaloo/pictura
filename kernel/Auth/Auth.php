<?php

namespace App\Kernel\Auth;

use App\Kernel\Config\ConfigInterface;
use App\Kernel\Database\Database;
use App\Kernel\Session\SessionInterface;

class Auth implements AuthInterface
{

    public function __construct(
        private Database $database,
        private SessionInterface $session,
        private ConfigInterface $config,
    )
    {}

    public function attempt(string $login, string $password): bool
    {
        $user = $this->database->first($this->tableName(),[
            $this->emailField() => $login,
        ]);

        if (!$user) {
            return false;
        }
        if (!password_verify($password, $user[$this->passwordField()])) {
            return false;
        }
        $this->session->set($this->idField(), $user[$this->idField()]);
        $this->session->set($this->isAdminField(), $user[$this->isAdminField()]);
        return true;
    }

    public function isCurrentUser($id): bool
    {
        if ($this->session->has($this->idField())) {
            if ($id == $this->session->get($this->idField())) {
                return true;
            }
        }
        return false;
    }

    public function isAdmin(): bool
    {
        if ($this->session->has($this->idField())) {
            if ($this->session->get($this->isAdminField())) {
                return true;
            }
        }
        return false;
    }

    public function logout(): void
    {
        $this->session->remove($this->idField());
    }

    public function check(): bool
    {
        return $this->session->has($this->idField());
    }

    public function getUser(): ?User
    {
        if (!$this->check()) {
            return null;
        }

        $user = $this->database->first($this->tableName(),[
            $this->idField() => $this->session->get($this->idField())
        ]);

        if ($user) {
            return new User(
                $user[$this->idField()],
                $user[$this->nameField()],
                $user[$this->emailField()],
                $user[$this->passwordField()],
                $user[$this->isAdminField()]
            );
        }
        return null;
    }

    public function tableName(): string
    {
        return $this->config->get('auth.table', 'users');
    }

    public function emailField(): string
    {
        return $this->config->get('auth.email_column', 'email');
    }

    public function passwordField(): string
    {
       return $this->config->get('auth.password_column', 'password');
    }

    public function idField(): string
    {
        return $this->config->get('auth.id_column', 'id');
    }

    public function isAdminField(): string
    {
        return $this->config->get('auth.is_admin_column', 'is_admin');
    }
    public function nameField(): string
    {
        return $this->config->get('auth.name_column', 'name');
    }
}