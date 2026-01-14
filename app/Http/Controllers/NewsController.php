<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Services\NewsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function __construct(
        private readonly NewsService $newsService,
    ) {
    }

    /**
     * Display a listing of news.
     */
    public function index(): JsonResponse
    {
        return response()->json($this->newsService->list(15));
    }

    /**
     * Store a newly created news item.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $news = $this->newsService->create($data);

        return response()->json($news, 201);
    }

    /**
     * Display the specified news item with cursor-paginated comments.
     */
    public function show(Request $request, News $news): JsonResponse
    {
        $perPage = (int) $request->query('per_page', 10);

        return response()->json($this->newsService->showWithComments($news, $perPage));
    }

    /**
     * Update the specified news item.
     */
    public function update(Request $request, News $news): JsonResponse
    {
        $data = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $news = $this->newsService->update($news, $data);

        return response()->json($news);
    }

    /**
     * Remove the specified news item.
     */
    public function destroy(News $news): JsonResponse
    {
        $this->newsService->delete($news);

        return response()->json(null, 204);
    }

    /**
     * Store a new comment for the given news item.
     */
    public function storeComment(Request $request, News $news): JsonResponse
    {
        $data = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'body' => ['required', 'string'],
        ]);

        $comment = $this->newsService->addComment($news, (int) $data['user_id'], $data['body']);

        return response()->json($comment, 201);
    }
}


