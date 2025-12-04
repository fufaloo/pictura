<?php

namespace App\Controllers;

use App\Kernel\Controller\Controller;

class UploadController extends Controller
{
    public function index(): void
    {
        $this->view('upload',[
            'page' => 'upload'
        ]);
    }

    public function upload(): void
    {
        $file = $this->getRequest()->getFile('image');
        $post = [
            'name_post' => $this->getRequest()->getInput('name'),
            'description_post' => $this->getRequest()->getInput('description'),
            'image_type' => $file->getExtension(),
        ];
        if ($this->getRequest()->getInput('tags') == null){
            $tags = [];
        } else {
            $tags = $this->getRequest()->getInput('tags');
        }
        $idPost = $this->getDatabase()->insertPost($file,'posts', $post, 'tags', $tags);

        if ($idPost) {
            $this->redirect('post?id='.$idPost);
        } else {
            $this->redirect('upload');
        }
    }
}