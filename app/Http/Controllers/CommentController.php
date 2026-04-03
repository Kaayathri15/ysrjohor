<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Comment;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class CommentController extends Controller
{
    /**
     * Store a newly created comment in storage.
     */
    public function store(StoreCommentRequest $request): JsonResponse
    {
        try {
            // Create the comment
            $comment = Comment::create([
                'campaign_id' => $request->campaign_id,
                'parent_id' => $request->parent_id,
                'name' => $request->name,
                'email' => $request->email,
                'message' => $request->message,
                'status' => 'approved',
                'is_approved' => true,
            ]);

            // Log the comment creation
            Log::info('Comment created', [
                'comment_id' => $comment->id,
                'campaign_id' => $request->campaign_id,
                'name' => $request->name,
                'email' => $request->email,
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Thank you for your comment! Your comment has been posted successfully.'
            ]);

        } catch (\Exception $e) {
            Log::error('Comment creation failed', [
                'error' => $e->getMessage(),
                'request_data' => $request->all(),
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'There was an error submitting your comment. Please try again.'
            ], 500);
        }
    }
}
