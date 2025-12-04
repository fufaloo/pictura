<?php

namespace App\Controllers;

use App\Kernel\Controller\Controller;
use App\Models\Post;
use App\Services\CommentsService;
use App\Services\LikesService;
use App\Services\PostsService;
use App\Services\ReportsService;

class PostController extends Controller
{
    public function index(): void
    {
        $postsService = new PostsService($this->getDatabase());
        $commentsService = new CommentsService($this->getDatabase());

        list($post, $tags) = $postsService->get($this->getRequest()->getInput('id'));

        $search = $post->getName();
        foreach ($tags as $tag) {
            $search .= " {$tag->getName()}";
        }

        $similarPosts = $postsService->search($search);
        $comments = $commentsService->getFromPost($post->getId());

        $this->view('post',[
            'post' => $post,
            'tags' => $tags,
            'similarPosts' => $similarPosts,
            'comments' => $comments,
            'url'=>$this->getConfig()->get('app.url').'/storage/posts/'.$post->getId().'/original'
        ]);
    }

    public function toggleLike(){
        $likesService = new LikesService($this->getDatabase());
        $postId = $this->getRequest()->getInput('id_post');
        $userId = $this->getAuth()->getUser()->getId();
        $action = $this->getRequest()->getInput('action');
        try {
            $success = false;
            if($action == 'like'){
                $row = $likesService->like($postId, $userId);
                if ($row){
                    $success = true;
                }
            } else {
                if ($likesService->unlike($postId, $userId)){
                    $success = true;
                }
            }

            if($success){
                echo json_encode([
                    'success' => true,
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => "Ошибка соединения"
                ]);
            }
        } catch(\Exception $e){
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
        exit;
    }

    public function handleComment(){
        $commentsService = new CommentsService($this->getDatabase());
        if ($this->getRequest()->getInput('action')=='delete'){
            try {
                if ($commentsService->delete($this->getRequest()->getInput('id'))){
                    echo json_encode([
                        'success' => true,
                    ]);
                } else {
                    echo json_encode([
                        'success' => false,
                    ]);
                }
            } catch (\Exception $e){
                echo json_encode([
                    'success' => false,
                    'message' => $e->getMessage()
                ]);
            }
        } else {
            try {
                $idUser = $this->getAuth()->getUser()->getId();
                $idPost = $this->getRequest()->getInput('id_post');
                $text = $this->getRequest()->getInput('text');
                $id = $commentsService->insert($idPost, $idUser, $text);
                if ($id){
                    $comment = $commentsService->get($id);
                    $data = [
                        'id' => $comment->getId(),
                        'text' => $comment->getText(),
                        'date' => $comment->getDate(),
                        'id_user' => $comment->getUser()->getId(),
                        'name_user' => $comment->getUser()->getName(),
                        'avatar_user' => $this->getStorage()->url("users/".$comment->getUser()->getId()."/original.".$comment->getUser()->getAvatarType())
                    ];
                    echo json_encode([
                        'success' => true,
                        'comment' => $data,
                    ]);
                } else{
                    echo json_encode([
                        'success' => false,
                    ]);
                }
            } catch (\Exception $e){
                echo json_encode([
                    'success' => false,
                    'message' => $e->getMessage()
                ]);
            }
        }
        exit;
    }

    public function handleReport(){
        try {
            $reportsService = new ReportsService($this->getDatabase());
            $idUser = $this->getAuth()->getUser()->getId();
            $idPost = $this->getRequest()->getInput('id_post');
            $type = $this->getRequest()->getInput('type_report');
            $description = $this->getRequest()->getInput('description_report');

            if ($reportsService->get($idPost, $idUser)!=null) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Вы уже жаловались на этот пост'
                ]);
                exit;
            }

            $rows = $reportsService->insert($idPost, $idUser, $type, $description);
            if ($rows != 0){
                echo json_encode([
                    'success' => true
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Что-то пошло не так'
                ]);
            }
        } catch (\Exception $e){
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
        exit;
    }

    public function delete()
    {
        $idPost = $this->getRequest()->getInput('id_post');
        $postsService = new PostsService($this->getDatabase());
        if ($postsService->delete($idPost)){
            echo json_encode([
                'success' => true,
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Что-то пошло не так'
            ]);
        }
        exit;
    }

}