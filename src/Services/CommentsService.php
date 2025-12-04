<?php

namespace App\Services;

use App\Kernel\Database\DatabaseInterface;
use App\Models\Comment;
use App\Models\User;

class CommentsService
{
    public function __construct(
        private DatabaseInterface $database,
    )
    {
    }

    public function delete($id): bool
    {
        $rows = $this->database->delete('comments',[
            'id_comment' => $id,
        ]);

        return $rows ? true : false;
    }

    public function insert($idPost, $idUser, $text): int
    {
        $id = $this->database->insert('comments',[
            'id_post' => $idPost,
            'id_user' => $idUser,
            'text_comment' => $text,
        ]);

        return $id;
    }

    public function get($id): Comment
    {
        $timeService = new TimeService();
        $sql = "SELECT c.*, u.* FROM comments c LEFT JOIN users u ON c.id_user=u.id_user WHERE c.id_comment = ".$id.";";
        $comment = $this->database->query($sql)[0];
        $comment = new Comment(
                $comment['id_comment'],
                new User(
                    $comment['id_user'],
                    $comment['name_user'],
                    ($comment['avatar_type']==null) ? '' : $comment['avatar_type'],
                ),
                $comment['text_comment'],
                $timeService->timeAgo($comment['date_comment'], "Europe/Moscow"),
        );
        return $comment;
    }

    public function getFromPost(int $idPost): array
    {
        $timeService = new TimeService();
        $sql = "SELECT c.*, u.* FROM comments c LEFT JOIN users u ON c.id_user=u.id_user WHERE c.id_post = ".$idPost." ORDER BY c.date_comment DESC;";
        $comments = $this->database->query($sql);
        //dd($comments[0]['date_comment']);
        $comments = array_map(function ($comment) use ($timeService) {
            return new Comment(
                $comment['id_comment'],
                new User(
                    $comment['id_user'],
                    $comment['name_user'],
                    ($comment['avatar_type']==null) ? '' : $comment['avatar_type'],
                ),
                $comment['text_comment'],
                $timeService->timeAgo($comment['date_comment'], "Europe/Moscow"),
            );
        }, $comments);
        return $comments;
    }
}