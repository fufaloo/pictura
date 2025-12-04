<?php

namespace App\Services;

use App\Kernel\Database\DatabaseInterface;
use App\Models\Tag;

class TagsService
{
    public function __construct(
        private DatabaseInterface $database,
    )
    {
    }

    public function getPopular()
    {
        $sql = "SELECT 
                t.*,
                COUNT(*) AS likes_count
            FROM users_like_posts ulp
            JOIN posts p ON p.id_post = ulp.id_post
            JOIN posts_tags pt ON pt.id_post = ulp.id_post
            JOIN tags t ON t.id_tag = pt.id_tag
            WHERE ulp.date_like >= NOW() - INTERVAL 7 DAY
            AND p.deleted_at_post IS NULL
            GROUP BY t.id_tag, t.name_tag
            ORDER BY likes_count DESC
            LIMIT 7;";
        $tags = $this->database->query($sql);

        $tags = array_map(function ($tag) {
            return new Tag(
                $tag['id_tag'],
                $tag['name_tag']
            );
        }, $tags);

        return $tags;
    }

    public function getSearched($search)
    {
        $sql = "SELECT 
                t.*
            FROM tags t
            WHERE t.name_tag LIKE '%$search%'
            LIMIT 7;";
        $tags = $this->database->query($sql);

        $tags = array_map(function ($tag) {
            return new Tag(
                $tag['id_tag'],
                $tag['name_tag']
            );
        }, $tags);

        return $tags;
    }

}