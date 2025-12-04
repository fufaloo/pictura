<?php

namespace App\Controllers;

use App\Kernel\Controller\Controller;
use App\Services\PostsService;
use App\Services\UsersService;


class ProfileController extends Controller
{
    public function index(): void
    {
        $usersService = new UsersService($this->getDatabase());
        $postsService = new PostsService($this->getDatabase());

        $id = $this->getRequest()->getInput('id');
        if ($id == null) {
            $this->redirect('/');
        }

        $user = $usersService->get($id);

        list($created, $liked) = $postsService->getForProfile($id);


        $this->view('profile',[
            'user' => $user,
            'created' => $created,
            'liked' => $liked,
            'page' => 'profile'
        ]);
    }

    public function update(): void
    {
        $file = $this->getRequest()->getFile('avatar');
        if (empty($file->getName())) {
            $user = [
                'id_user' => $this->getRequest()->getInput('id'),
                'name_user' => $this->getRequest()->getInput('name'),
            ];
            $file = null;
        } else {
            $user = [
                'id_user' => $this->getRequest()->getInput('id'),
                'name_user' => $this->getRequest()->getInput('name'),
                'avatar_type' => $file->getExtension(),
            ];
        }

        if ($this->getDatabase()->updateUser('users',$user, $file)){
            $this->getSession()->set('profile_error', 'Не удалось изменить данные профиля');
        }
        $this->redirect('/profile?id='.$this->getRequest()->getInput('id'));


    }
}