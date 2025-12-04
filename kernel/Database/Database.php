<?php

namespace App\Kernel\Database;

use App\Kernel\Config\ConfigInterface;
use App\Kernel\Exceptions\FileNotMovedException;
use App\Kernel\Session\SessionInterface;
use App\Kernel\Upload\UploadedFileInterface;

class Database implements DatabaseInterface
{
    private \PDO $pdo;

    public function __construct(
        private ConfigInterface $config,
        private SessionInterface $session,
    )
    {
        $this->connect();
    }


    public function first(string $table, array $conditions = []): ?array
    {
        $where = '';

        if (count($conditions) > 0) {
            $where = 'WHERE '.implode(' AND ', array_map(fn ($field) => "$field = :$field", array_keys($conditions)));
        }

        $sql = "SELECT * FROM $table $where LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($conditions);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $result ? $result : null;
    }

    public function insert(string $table, array $data, bool $ignore = false, bool $hasAutoIncrement = true): int|false
    {
        try {
            $fields = array_keys($data);

            $columns = implode(', ', $fields);
            $binds = implode(', ', array_map(fn ($field) => ":$field", $fields));

            if ($ignore) {
                $sql = "INSERT IGNORE INTO $table ($columns) VALUES ($binds)";
            } else {
                $sql = "INSERT INTO $table ($columns) VALUES ($binds)";
            }

            $stmt = $this->pdo->prepare($sql);
            $result = $stmt->execute($data);
            if ($hasAutoIncrement){
                return (int) $this->pdo->lastInsertId();
            } else {
                return $result;
            }
        } catch (\PDOException $e) {
            return false;
        }
    }

    public function insertPost(UploadedFileInterface $file, string $postsTable, array $post, string $tagsTable, array $tags = []): int|false
    {
        try {
            $this->pdo->beginTransaction();
            $idPost = $this->insert($postsTable, $post);
            $userPost = [
                $this->config->get('auth.id_column') => $this->session->get($this->config->get('auth.id_column')),
                'id_post' => $idPost,
            ];
            $this->insert($this->config->get('auth.table')."_".$postsTable, $userPost);

            foreach ($tags as $tag) {
                if (empty($tag)) continue;
                $tagName = [
                    'name_tag' => $tag,
                ];
                $idTag = $this->insert($tagsTable, $tagName, true);
                if ($idTag == 0) {
                    $idTag = $this->first($tagsTable, $tagName)['id_tag'];
                }
                $postTags = [
                    'id_post' => $idPost,
                    'id_tag' => $idTag,
                ];
                $this->insert($postsTable."_".$tagsTable, $postTags);
            }
            if (!$file->move("posts/$idPost")){
                throw new FileNotMovedException("File was not moved");
            }

            $this->pdo->commit();
            return $idPost;
        } catch (\Exception $e) {
            $this->pdo->rollBack();
            return false;
        }
    }

    private function connect()
    {
        $driver = $this->config->get('database.driver');
        $host = $this->config->get('database.host');
        $port = $this->config->get('database.port');
        $database = $this->config->get('database.database');
        $charset = $this->config->get('database.charset');
        $username = $this->config->get('database.username');
        $password = $this->config->get('database.password');

        try {
            $this->pdo = new \PDO(
                "$driver:host=$host;port=$port;dbname=$database;charset=$charset",
                $username,
                $password
            );
        } catch (\PDOException $e) {
            exit("Database connection failed: {$e->getMessage()}");
        }
    }

    public function get(string $table, array $conditions = [], array $order = []): array
    {
        $where = '';
        $orderBy = [];
        if (count($conditions) > 0) {
            $where = 'WHERE '.implode(' AND ', array_map(fn ($field) => "$field = :$field", array_keys($conditions)));
        }
        if (count($order) > 0){
            $orderBy = 'ORDER BY '.implode(', ', array_map(fn ($field) => "$field $order[$field]", array_keys($order)));
        }

        $sql = "SELECT * FROM $table $where $orderBy";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($conditions);
        $result = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        return $result;
    }

    public function getPost(int $idPost): ?array
    {
        $sql = <<<SQL
        SELECT 
            p.*,
            u.*,
            COUNT(ulp.id_user) AS likes,
            CASE 
                WHEN ulp2.id_user IS NULL THEN 0 
                ELSE 1 
            END AS isLiked
        FROM users_posts up
        LEFT JOIN users u 
               ON up.id_user = u.id_user
        LEFT JOIN posts p 
               ON up.id_post = p.id_post
        
        -- Первый join: считаем общее количество лайков
        LEFT JOIN users_like_posts ulp 
               ON ulp.id_post = up.id_post
        
        -- Второй join: проверяем, лайкнул ли текущий пользователь
        LEFT JOIN users_like_posts ulp2
               ON ulp2.id_post = up.id_post
              AND ulp2.id_user = :currentUserId   -- ← ID текущего пользователя
        WHERE up.id_post = :idPost
        GROUP BY up.id_post
        SQL;

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['currentUserId' => $this->session->get($this->config->get('auth.id_column')),
            'idPost' => $idPost]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $result;
    }

    public function getTags(int $idPost): ?array
    {
        $sql = <<<SQL
            SELECT t.* FROM posts_tags pt LEFT JOIN tags t ON pt.id_tag=t.id_tag WHERE pt.id_post = :postId;
        SQL;
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['postId' => $idPost]);
        $result = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        return $result;
    }

    public function update(string $table, array $data, array $conditions = []): int|false
    {
        $fields = array_keys($data);
        $set = implode(', ', array_map(fn ($field) => "$field = :$field", $fields));
        $where = '';
        if (count($conditions) > 0) {
            $where = 'WHERE '.implode(' AND ', array_map(fn($field) => "$field = '{$conditions[$field]}'", array_keys($conditions)));
        }
        $sql = "UPDATE $table SET $set $where";
        $stmt = $this->pdo->prepare($sql);
        error_log($sql);
        return $stmt->execute($data);
    }

    public function updateUser(string $table, array $user, UploadedFileInterface $file = null): int|false
    {
        try {
            $this->pdo->beginTransaction();
            $idUser = $user['id_user'];
            $this->update($table, $user, ['id_user' => $idUser]);

            if ($file!=null) {
                if (!$file->move("users/$idUser")) {
                    throw new FileNotMovedException("File was not moved");
                }
            }

            $this->pdo->commit();
            return true;
        } catch (\Exception $e) {
            $this->pdo->rollBack();
            return false;
        }
    }

    public function getPostsFromRelation($relationTable, $relationField, $value): array
    {
        $sql = "
            SELECT p.*
            FROM posts p 
            INNER JOIN {$relationTable} r ON p.id_post = r.id_post 
            WHERE r.{$relationField} = {$value}
            AND p.deleted_at_post IS NULL
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function delete(string $table, array $conditions = []): int|false
    {
        $where = '';

        if (count($conditions) > 0) {
            $where = 'WHERE '.implode(' AND ', array_map(fn ($field) => "$field = :$field", array_keys($conditions)));
        }

        $sql = "DELETE FROM $table $where";
        $stmt = $this->pdo->prepare($sql);
        $result = $stmt->execute($conditions);
        return $result;
    }

    public function query(string $sql, array $params = []): array
    {
        if (empty($params)) {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } else {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }
    }

    public function execute(string $sql, array $params = []): bool
    {
        if (empty($params)) {
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute();
        } else {
            $stmt = $this->pdo->prepare($sql);
            return  $stmt->execute($params);
        }
    }

    public function deletePostFromReports($idPost, $idAdmin): bool
    {
        try {
            $this->pdo->beginTransaction();
            $sql = "UPDATE reports SET status_report='resolved', reviewed_by_report = $idAdmin, action_taken_report='post_removed' WHERE status_report = 'pending' AND id_post = $idPost";
            $this->pdo->prepare($sql)->execute();
            $sql = "UPDATE posts SET deleted_at_post= NOW() WHERE id_post = $idPost";
            $this->pdo->prepare($sql)->execute();
            $this->pdo->commit();
            return true;
        } catch (\Exception $e) {
            $this->pdo->rollBack();
            return false;
        }
    }
}