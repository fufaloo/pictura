<?php

namespace App\Services;

use App\Kernel\Database\DatabaseInterface;
use App\Models\User;

class UsersService
{
    public function __construct(
        private DatabaseInterface $database,
    )
    {
    }

    /**
     * @return User|null
     */
    public function get($id): ?User
    {
        $usersql = $this->database->first("users",[
            "id_user" => $id
        ]);

        $user = new User(
            $usersql['id_user'],
            $usersql['name_user'],
            ($usersql['avatar_type']==null) ? '' : $usersql['avatar_type'],
        );

        return $user;
    }

}