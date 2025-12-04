<?php

namespace App\Kernel\Controller;

use App\Kernel\Auth\AuthInterface;
use App\Kernel\Config\ConfigInterface;
use App\Kernel\Database\DatabaseInterface;
use App\Kernel\HTTP\RedirectInterface;
use App\Kernel\HTTP\RequestInterface;
use App\Kernel\Session\SessionInterface;
use App\Kernel\Storage\StorageInterface;
use App\Kernel\View\ViewInterface;

abstract class Controller
{
    private ViewInterface $view;
    private RequestInterface $request;
    private RedirectInterface $redirect;
    private SessionInterface $session;
    private DatabaseInterface $database;
    private AuthInterface $auth;
    private StorageInterface $storage;
    private ConfigInterface $config;

    public function getConfig(): ConfigInterface
    {
        return $this->config;
    }

    public function setConfig(ConfigInterface $config): void
    {
        $this->config = $config;
    }





    public function setStorage(StorageInterface $storage): void
    {
        $this->storage = $storage;
    }
    public function getStorage(): StorageInterface
    {
        return $this->storage;
    }

    public function setAuth(AuthInterface $auth): void
    {
        $this->auth = $auth;
    }
    public function getAuth(): AuthInterface
    {
        return $this->auth;
    }

    public function setDatabase(DatabaseInterface $database): void
    {
        $this->database = $database;
    }
    public function getDatabase(): DatabaseInterface
    {
        return $this->database;
    }

    public function setSession(SessionInterface $session): void
    {
        $this->session = $session;
    }
    public function getSession(): SessionInterface
    {
        return $this->session;
    }

    public function view(string $name, array $data = []): void
    {
        $this->view->page($name, $data);
    }
    public function setView(ViewInterface $view): void
    {
        $this->view = $view;
    }

    public function getRequest(): RequestInterface
    {
        return $this->request;
    }
    public function setRequest(RequestInterface $request): void
    {
        $this->request = $request;
    }

    public function setRedirect(RedirectInterface $redirect): void
    {
        $this->redirect = $redirect;
    }
    public function redirect(string $url): void
    {
        $this->redirect->to($url);
    }
}