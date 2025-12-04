<?php

namespace App\Services;


use App\Kernel\Database\DatabaseInterface;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use DateTime;
use DateTimeZone;

class PostsService
{
    public function __construct(
        private DatabaseInterface $database,
    )
    {
    }

    /**
     * @return array<Post>|null
     */
    public function all(string $sort): ?array
    {
        switch ($sort) {
            case 'old':
                $order = 'ORDER BY p.date_post ASC';
                break;
            case 'popular':
                $order = 'ORDER BY likes DESC, p.date_post DESC';
                break;
            case 'new':
                $order = 'ORDER BY p.date_post DESC';
                break;
        }

        $posts = $this->database->query("SELECT DISTINCT p.*, COALESCE(COUNT(u.id_user), 0) as likes FROM posts p LEFT JOIN users_like_posts u ON p.id_post=u.id_post WHERE deleted_at_post IS NULL GROUP BY p.id_post $order;");

        $posts = array_map(function ($post) {
            return new Post(
                $post['id_post'],
                $post['name_post'],
                $post['description_post'],
                $post['date_post'],
                $post['image_type'],
            );
        }, $posts);

        return $posts;
    }

    public function get(int $postId): array
    {
        $timeService = new TimeService();

        $postAndUser = $this->database->getPost($postId);

        $post =  new Post(
            $postAndUser['id_post'],
            $postAndUser['name_post'],
            $postAndUser['description_post'],
            $timeService->timeAgo($postAndUser['date_post']),
            $postAndUser['image_type'],
        );
        $post->setLikes($postAndUser['likes']);
        $post->setIsLiked($postAndUser['isLiked']);
        $post->setUser(new User(
            $postAndUser['id_user'],
            $postAndUser['name_user'],
            ($postAndUser['avatar_type']==null) ? '' : $postAndUser['avatar_type'],
        ));


        $tags = $this->database->getTags($postId);

        $tags = array_map(function ($tag) {
            return new Tag(
                $tag['id_tag'],
                $tag['name_tag'],
            );
        }, $tags);


        return [$post, $tags];
    }

    public function getForProfile(int $idUser): array
    {
        $created = $this->database->getPostsFromRelation('users_posts', 'id_user', $idUser);
        $created = array_map(function ($post) {
            return new Post(
                $post['id_post'],
                $post['name_post'],
                $post['description_post'],
                $post['date_post'],
                $post['image_type'],
            );
        }, $created);

        $liked = $this->database->getPostsFromRelation('users_like_posts', 'id_user', $idUser);
        $liked = array_map(function ($post) {
            return new Post(
                $post['id_post'],
                $post['name_post'],
                $post['description_post'],
                $post['date_post'],
                $post['image_type'],
            );
        }, $liked);

        return [$created, $liked];
    }

    public function search(string $search, string $sort = 'relevant'): array
    {
        switch ($sort) {
            case 'old':
                $order = 'ORDER BY p.date_post ASC';
                break;
            case 'popular':
                $order = 'ORDER BY likes DESC, p.date_post DESC';
                break;
            case 'new':
                $order = 'ORDER BY p.date_post DESC';
                break;
            case 'relevant':
                $order = 'ORDER BY relevance DESC, p.date_post DESC';
                break;
        }

        $stopWords = [
            'the','a','an','in','on','at','for','of','with','and','or','to','from','by','as',
            'is','are','was','were','be','been','being','this','that'
        ];

        $search = trim(mb_strtolower($search));

        $words = preg_split('/\s+/', $search);

        $words = array_filter($words, function ($w) use ($stopWords) {
            return mb_strlen($w) > 1 && !in_array($w, $stopWords);
        });

        $words = array_slice($words, 0, 5);

        $params = [':search' => $search];

        // динамический CASE для тегов
        $tagCases = "";

        foreach ($words as $i => $word) {
            $key = ":w$i";
            $params[$key] = $word;

            $tagCases .= "
                + CASE WHEN t.name_tag LIKE CONCAT('%', $key, '%') THEN 10 ELSE 0 END
                + CASE WHEN p.name_post LIKE CONCAT('%', $key, '%') THEN 10 ELSE 0 END
            ";
        }

        // подставляем динамический CASE
        $sql = str_replace('"DYNAMIC_TAG_CASES"', $tagCases, $this->getSearchSQL($order));



        $posts = $this->database->query($sql, $params);


        $posts = array_map(function ($post) {
            return new Post(
                $post['id_post'],
                $post['name_post'],
                $post['description_post'],
                $post['date_post'],
                $post['image_type'],
            );
        }, $posts);
        return $posts;
    }


    private function getSearchSQL(string $order): string
    {
        return "
        SELECT 
            p.*,
            COALESCE(COUNT(ulp.id_user), 0) as likes,
            (
                CASE
                    WHEN p.name_post = :search THEN 100
                    WHEN t_full.tag_exact = 1 THEN 90
                    WHEN p.name_post LIKE CONCAT('%', :search, '%') THEN 80
                    ELSE 0
                END
            )
            +
            IFNULL(t_words.tag_relevance, 0) AS relevance

        FROM posts p

        LEFT JOIN (
            SELECT 
                pt.id_post,
                t.name_tag,
                CASE WHEN t.name_tag = :search THEN 1 ELSE 0 END AS tag_exact
            FROM posts_tags pt
            JOIN tags t ON t.id_tag = pt.id_tag
        ) AS t_full ON t_full.id_post = p.id_post

        LEFT JOIN (
            SELECT pt.id_post,
                   SUM(
                        \"DYNAMIC_TAG_CASES\"
                   ) AS tag_relevance
            FROM posts_tags pt
            JOIN tags t ON t.id_tag = pt.id_tag
            JOIN posts p ON p.id_post = pt.id_post
            GROUP BY pt.id_post
        ) AS t_words ON t_words.id_post = p.id_post
        
        LEFT JOIN users_like_posts ulp ON p.id_post=ulp.id_post

        WHERE 
            p.deleted_at_post IS NULL AND
            (
                p.name_post LIKE CONCAT('%', :search, '%')
                 OR t_full.name_tag = :search
                 OR t_full.name_tag IS NOT NULL
            )

        GROUP BY p.id_post, p.name_post
        HAVING relevance > 0
        $order
    ";
    }


    public function delete($idPost)
    {
        return $this->database->execute("UPDATE posts SET deleted_at_post = NOW() WHERE id_post = $idPost;");
    }



}