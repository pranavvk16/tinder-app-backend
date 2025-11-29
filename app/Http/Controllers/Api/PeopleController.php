<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\User;
use App\Models\UserInteraction;
use Illuminate\Validation\Rule;
use App\Http\Resources\UserResource;

class PeopleController extends Controller
{
    /**
     * Retrieves a paginated list of recommended people for the authenticated user.
     * Recommendations should exclude people the user has already liked or disliked.
     */
    public function recommended(Request $request): JsonResponse
    {
        // Without authentication, we just return a random set of users
        $perPage = $request->query('per_page', 15);
        $recommendedPeople = User::with('images')->inRandomOrder()->paginate($perPage);

        return UserResource::collection($recommendedPeople)->response();
    }

    /**
     * Records a 'like' interaction from the authenticated user to the specified person.
     */
    public function like(Request $request, string $id): JsonResponse
    {
        return $this->handleInteraction($request, $id, 'like');
    }

    /**
     * Records a 'dislike' interaction from the authenticated user to the specified person.
     */
    public function dislike(Request $request, string $id): JsonResponse
    {
        return $this->handleInteraction($request, $id, 'dislike');
    }

    /**
     * Handles the interaction (like/dislike) logic.
     */
    protected function handleInteraction(Request $request, string $swipedId, string $type): JsonResponse
    {
        // For demonstration without authentication, assume a "default" swiper if available, or return error.
        // In a real app, this would be the authenticated user's ID.
        // For now, let's assume 'Test User' with ID 1 is the swiper for interactions if no authenticated user.
        $swiper = User::first(); // Or a specific ID if you have one
        if (!$swiper) {
            return response()->json(['message' => 'No default swiper user found. Please create at least one user.'], 401);
        }
        $swiperId = $swiper->id;

        // Check if the target user exists
        $swipedUser = User::find($swipedId);
        if (!$swipedUser) {
            return response()->json(['message' => 'Person not found.'], 404);
        }

        // Ensure user cannot swipe on themselves
        if ($swiperId == $swipedId) {
            return response()->json(['message' => 'User cannot interact with themselves.'], 409);
        }

        // Check for existing interaction
        $existingInteraction = UserInteraction::where('swiper_id', $swiperId)
            ->where('swiped_id', $swipedId)
            ->first();

        if ($existingInteraction) {
            return response()->json(['message' => 'User has already interacted with this person.'], 409);
        }

        UserInteraction::create([
            'swiper_id' => $swiperId,
            'swiped_id' => $swipedId,
            'type' => $type,
            'created_at' => now(), // Manually set created_at since timestamps are off
        ]);

        return response()->json(['message' => "Person {$type}d successfully."]);
    }

    /**
     * Retrieves a list of people that the authenticated user has previously liked.
     */
    public function liked(Request $request): JsonResponse
    {
        // For demonstration without authentication, assume a "default" swiper if available.
        // In a real app, this would be the authenticated user's ID.
        $swiper = User::first(); // Or a specific ID if you have one
        if (!$swiper) {
            return response()->json(['message' => 'No default swiper user found. Please create at least one user.'], 401);
        }

        $likedPeople = $swiper->likes()->with(['swipedUser.images'])->get()->map(function ($interaction) {
            return $interaction->swipedUser;
        });

        return UserResource::collection($likedPeople)->response();
    }
}
