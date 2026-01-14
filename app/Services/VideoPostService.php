<?php

namespace App\Services;

use App\Models\VideoPost;
use App\Repositories\Contracts\CommentRepositoryInterface;
use App\Repositories\Contracts\VideoPostRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class VideoPostService
{
    public function __construct(
        private readonly VideoPostRepositoryInterface $videoPostRepository,
        private readonly CommentRepositoryInterface $commentRepository,
    ) {
    }

    public function list(int $perPage = 15): LengthAwarePaginator
    {
        return $this->videoPostRepository->paginate($perPage);
    }

    public function create(array $data): VideoPost
    {
        return $this->videoPostRepository->create($data);
    }

    public function update(VideoPost $videoPost, array $data): VideoPost
    {
        return $this->videoPostRepository->update($videoPost, $data);
    }

    public function delete(VideoPost $videoPost): void
    {
        $this->videoPostRepository->delete($videoPost);
    }

    /**
     * Return video post data + cursor-paginated comments payload.
     */
    public function showWithComments(VideoPost $videoPost, int $perPage = 10): array
    {
        $comments = $this->commentRepository->cursorPaginateFor($videoPost, $perPage);

        return [
            'data' => [
                'id' => $videoPost->id,
                'title' => $videoPost->title,
                'description' => $videoPost->description,
                'created_at' => $videoPost->created_at,
                'updated_at' => $videoPost->updated_at,
                'comments' => $comments->items(),
            ],
            'comments_pagination' => [
                'per_page' => $comments->perPage(),
                'next_cursor' => optional($comments->nextCursor())->encode(),
                'prev_cursor' => optional($comments->previousCursor())->encode(),
            ],
        ];
    }

    public function addComment(VideoPost $videoPost, int $userId, string $body)
    {
        $comment = $this->commentRepository->createFor($videoPost, $userId, $body);

        return $comment->load('user');
    }
}


