<?php

namespace App\Http\Controllers;

use App\Models\VideoPost;
use App\Services\VideoPostService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VideoPostController extends Controller
{
    public function __construct(
        private readonly VideoPostService $videoPostService,
    ) {
    }

    /**
     * Display a listing of video posts.
     */
    public function index(): JsonResponse
    {
        return response()->json($this->videoPostService->list(15));
    }

    /**
     * Store a newly created video post.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $videoPost = $this->videoPostService->create($data);

        return response()->json($videoPost, 201);
    }

    /**
     * Display the specified video post with cursor-paginated comments.
     */
    public function show(Request $request, VideoPost $videoPost): JsonResponse
    {
        $perPage = (int) $request->query('per_page', 10);

        return response()->json($this->videoPostService->showWithComments($videoPost, $perPage));
    }

    /**
     * Update the specified video post.
     */
    public function update(Request $request, VideoPost $videoPost): JsonResponse
    {
        $data = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $videoPost = $this->videoPostService->update($videoPost, $data);

        return response()->json($videoPost);
    }

    /**
     * Remove the specified video post.
     */
    public function destroy(VideoPost $videoPost): JsonResponse
    {
        $this->videoPostService->delete($videoPost);

        return response()->json(null, 204);
    }

    /**
     * Store a new comment for the given video post.
     */
    public function storeComment(Request $request, VideoPost $videoPost): JsonResponse
    {
        $data = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'body' => ['required', 'string'],
        ]);

        $comment = $this->videoPostService->addComment($videoPost, (int) $data['user_id'], $data['body']);

        return response()->json($comment, 201);
    }
}


