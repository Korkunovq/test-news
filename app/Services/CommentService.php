<?php

namespace App\Services;

use App\Models\Comment;
use App\Repositories\Contracts\CommentRepositoryInterface;

class CommentService
{
    public function __construct(
        private readonly CommentRepositoryInterface $commentRepository,
    ) {
    }

    public function create(int $userId, string $body, string $commentableType, int $commentableId): Comment
    {
        $commentable = $this->commentRepository->resolveCommentable($commentableType, $commentableId);

        $comment = $this->commentRepository->createFor($commentable, $userId, $body);

        return $comment->load('user');
    }

    public function show(Comment $comment): Comment
    {
        return $this->commentRepository->loadForShow($comment);
    }

    public function update(Comment $comment, array $data): Comment
    {
        $comment = $this->commentRepository->update($comment, $data);

        return $comment->load('user');
    }

    public function delete(Comment $comment): void
    {
        $this->commentRepository->delete($comment);
    }
}


