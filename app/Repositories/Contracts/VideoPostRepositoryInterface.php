<?php

namespace App\Repositories\Contracts;

use App\Models\VideoPost;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface VideoPostRepositoryInterface
{
    public function paginate(int $perPage = 15): LengthAwarePaginator;

    public function create(array $data): VideoPost;

    public function update(VideoPost $videoPost, array $data): VideoPost;

    public function delete(VideoPost $videoPost): void;
}


