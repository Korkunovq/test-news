<?php

namespace App\Repositories\Contracts;

use App\Models\Comment;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Database\Eloquent\Model;

interface CommentRepositoryInterface
{
    public function createFor(Model $commentable, int $userId, string $body): Comment;

    public function update(Comment $comment, array $data): Comment;

    public function delete(Comment $comment): void;

    public function loadForShow(Comment $comment): Comment;

    public function cursorPaginateFor(Model $commentable, int $perPage = 10): CursorPaginator;

    public function resolveCommentable(string $type, int $id): Model;
}


