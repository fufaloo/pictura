<?php

namespace App\Services;

use App\Kernel\Database\DatabaseInterface;

class LikesService
{
    public function __construct(
        private DatabaseInterface $database,
    )
    {
    }

    public function like($postId, $userId): bool
    {
        $id = $this->database->insert('users_like_posts',[
            'id_user' => $userId,
            'id_post' => $postId,
        ],
        hasAutoIncrement: false);

        return $id ? true : false;
    }

    public function unlike($postId, $userId): bool
    {
        $rows = $this->database->delete('users_like_posts',[
            'id_user' => $userId,
            'id_post' => $postId,
        ]);

        return $rows ? true : false;
    }
}