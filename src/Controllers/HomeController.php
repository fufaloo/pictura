<?php

namespace App\Controllers;

use App\Kernel\Controller\Controller;
use App\Services\PostsService;
use App\Services\TagsService;

class HomeController extends Controller
{


    public function index(): void
    {
        $search = '';
        $sort = 'new';
        if ($this->getRequest()->getInput('sort')!=null){
            $sort = $this->getRequest()->getInput('sort');
        }
        if($this->getRequest()->getInput('search')==null){
            $posts = $this->noSearch($sort);
        } else {
            $search = $this->getRequest()->getInput('search');
            $posts = $this->withSearch($search, $sort);
        }

        $this->view('home',[
            'posts' => $posts,
            'search' => $search,
            'sort' => $sort,
            'page' => 'home'
        ]);
    }


    public function getTags()
    {
        if($this->getRequest()->getInput('search')==null){
            echo json_encode([
                'success'=>true,
                'tags' => $this->getPopularTags(),
            ]);
        } else {
            $search = $this->getRequest()->getInput('search');
            echo json_encode([
                'success'=>true,
                'tags' => $this->getSearchedTags($search),
            ]);
        }
    }

    private function getPopularTags(): array
    {
        $tagsService = new TagsService($this->getDatabase());
        $tags = $tagsService->getPopular();
        $tagNames = array_map(function($tag) {
            return $tag->getName();
        }, $tags);
        return $tagNames;

    }

    private function getSearchedTags($search): array
    {
        $tagsService = new TagsService($this->getDatabase());
        $tags = $tagsService->getSearched($search);
        $tagNames = array_map(function($tag) {
            return $tag->getName();
        }, $tags);
        return $tagNames;
    }

    private function withSearch(string $search, string $sort): array
    {
        $postsService = new PostsService($this->getDatabase());
        return $postsService->search($search, $sort);
    }

    private function noSearch($sort): array
    {
        $postsService = new PostsService($this->getDatabase());
        return $postsService->all($sort);
    }




}