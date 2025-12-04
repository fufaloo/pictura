<?php

namespace App\Models;

class Report
{
    private Post $post;
    private User $user;
    private string $type;
    private string $description;
    private string $status;

    private string $createdAt;
    private User $reviewedBy;
    private string $actionTaken;


    /**
     * @param Post $post
     * @param User $user
     * @param string $type
     * @param string $description
     * @param string $status
     * @param string $createdAt
     */
    public function __construct(
        Post $post,
        User $user,
        string $type,
        string $description,
        string $status,
        string $createdAt,
    )
    {
        $this->post = $post;
        $this->user = $user;
        $this->type = $type;
        $this->description = $description;
        $this->status = $status;
        $this->createdAt = $createdAt;
    }


    public function setReviewedBy(User $reviewedBy): void
    {
        $this->reviewedBy = $reviewedBy;
    }

    public function setActionTaken(string $actionTaken): void
    {
        $this->actionTaken = $actionTaken;
    }
    public function getPost(): Post
    {
        return $this->post;
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }

    public function getReviewedBy(): User
    {
        return $this->reviewedBy;
    }

    public function getActionTaken(): string
    {
        return $this->actionTaken;
    }


}