<?php

namespace App\Kernel\Database;

use App\Kernel\Upload\UploadedFileInterface;

interface DatabaseInterface
{
    public function insert(string $table, array $data, bool $ignore = false, bool $hasAutoIncrement = true): int|false;
    public function delete(string $table, array $conditions = []): int|false;
    public function get(string $table, array $conditions = [], array $order = []): array;
    public function update(string $table, array $data, array $conditions = []): int|false;
    public function first(string $table, array $conditions = []): ?array;
    public function insertPost(UploadedFileInterface $file, string $postsTable, array $post, string $tagsTable, array $tags = []): int|false;
    public function getPost(int $idPost): ?array;
    public function getTags(int $idPost): ?array;
    public function updateUser(string $table, array $user, UploadedFileInterface $file = null): int|false;

    public function getPostsFromRelation($relationTable, $relationField, $value): array;
    public function deletePostFromReports($idPost, $idAdmin): bool;
    public function query(string $sql, array $params = []): array;
    public function execute(string $sql, array $params = []): bool;
}