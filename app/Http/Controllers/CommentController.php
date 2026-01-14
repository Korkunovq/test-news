<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Services\CommentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CommentController extends Controller
{
    public function __construct(
        private readonly CommentService $commentService,
    ) {
    }

    /**
     * Store a newly created comment for a news, video post or another comment.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'body' => ['required', 'string'],
            'commentable_type' => [
                'required',
                'string',
                Rule::in(['news', 'video_post', 'comment']),
            ],
            'commentable_id' => ['required', 'integer'],
        ]);

        $comment = $this->commentService->create(
            (int) $data['user_id'],
            $data['body'],
            $data['commentable_type'],
            (int) $data['commentable_id'],
        );

        return response()->json($comment, 201);
    }

    /**
     * Display the specified comment with its immediate replies.
     */
    public function show(Comment $comment): JsonResponse
    {
        return response()->json($this->commentService->show($comment));
    }

    /**
     * Update the specified comment.
     */
    public function update(Request $request, Comment $comment): JsonResponse
    {
        $data = $request->validate([
            'body' => ['required', 'string'],
        ]);

        return response()->json($this->commentService->update($comment, $data));
    }

    /**
     * Remove the specified comment.
     */
    public function destroy(Comment $comment): JsonResponse
    {
        $this->commentService->delete($comment);

        return response()->json(null, 204);
    }
}


