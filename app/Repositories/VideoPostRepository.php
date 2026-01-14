<?php

namespace App\Repositories;

use App\Models\VideoPost;
use App\Repositories\Contracts\VideoPostRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class VideoPostRepository implements VideoPostRepositoryInterface
{
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return VideoPost::query()
            ->latest()
            ->paginate($perPage);
    }

    public function create(array $data): VideoPost
    {
        return VideoPost::create($data);
    }

    public function update(VideoPost $videoPost, array $data): VideoPost
    {
        $videoPost->update($data);

        return $videoPost;
    }

    public function delete(VideoPost $videoPost): void
    {
        $videoPost->delete();
    }
}


