<?php

namespace App\Repositories;

use App\Models\Comment;
use App\Models\News;
use App\Models\VideoPost;
use App\Repositories\Contracts\CommentRepositoryInterface;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Database\Eloquent\Model;

class CommentRepository implements CommentRepositoryInterface
{
    public function createFor(Model $commentable, int $userId, string $body): Comment
    {
        $comment = new Comment([
            'user_id' => $userId,
            'body' => $body,
        ]);

        $commentable->comments()->save($comment);

        return $comment;
    }

    public function update(Comment $comment, array $data): Comment
    {
        $comment->update($data);

        return $comment;
    }

    public function delete(Comment $comment): void
    {
        $comment->delete();
    }

    public function loadForShow(Comment $comment): Comment
    {
        return $comment->load('user', 'replies.user');
    }

    public function cursorPaginateFor(Model $commentable, int $perPage = 10): CursorPaginator
    {
        return $commentable->comments()
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->cursorPaginate($perPage);
    }

    /**
     * Resolve commentable instance by type and id.
     */
    public function resolveCommentable(string $type, int $id): Model
    {
        return match ($type) {
            'news' => News::findOrFail($id),
            'video_post' => VideoPost::findOrFail($id),
            'comment' => Comment::findOrFail($id),
        };
    }
}


