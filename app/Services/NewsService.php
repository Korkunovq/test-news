<?php

namespace App\Services;

use App\Models\News;
use App\Repositories\Contracts\CommentRepositoryInterface;
use App\Repositories\Contracts\NewsRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class NewsService
{
    public function __construct(
        private readonly NewsRepositoryInterface $newsRepository,
        private readonly CommentRepositoryInterface $commentRepository,
    ) {
    }

    public function list(int $perPage = 15): LengthAwarePaginator
    {
        return $this->newsRepository->paginate($perPage);
    }

    public function create(array $data): News
    {
        return $this->newsRepository->create($data);
    }

    public function update(News $news, array $data): News
    {
        return $this->newsRepository->update($news, $data);
    }

    public function delete(News $news): void
    {
        $this->newsRepository->delete($news);
    }

    /**
     * Return news data + cursor-paginated comments payload.
     */
    public function showWithComments(News $news, int $perPage = 10): array
    {
        $comments = $this->commentRepository->cursorPaginateFor($news, $perPage);

        return [
            'data' => [
                'id' => $news->id,
                'title' => $news->title,
                'description' => $news->description,
                'created_at' => $news->created_at,
                'updated_at' => $news->updated_at,
                'comments' => $comments->items(),
            ],
            'comments_pagination' => [
                'per_page' => $comments->perPage(),
                'next_cursor' => optional($comments->nextCursor())->encode(),
                'prev_cursor' => optional($comments->previousCursor())->encode(),
            ],
        ];
    }

    public function addComment(News $news, int $userId, string $body)
    {
        $comment = $this->commentRepository->createFor($news, $userId, $body);

        return $comment->load('user');
    }
}


