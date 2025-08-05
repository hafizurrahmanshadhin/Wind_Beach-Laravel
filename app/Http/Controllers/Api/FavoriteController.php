<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Favorite\StoreFavoriteRequest;
use App\Http\Resources\Api\Favorite\FavoriteResource;
use App\Models\Favorite;
use App\Services\Api\Favorite\FavoriteService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FavoriteController extends Controller {
    protected $favoriteService;

    public function __construct(FavoriteService $favoriteService) {
        $this->favoriteService = $favoriteService;
    }

    /**
     * Display a listing of the user's favorites.

     * @param  Request  $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse {
        try {
            $favorites = $this->favoriteService->getFavorites($request->user());
            return Helper::jsonResponse(true, 'Favorites fetched successfully.', 200, FavoriteResource::collection($favorites));
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to fetch favorites.', 500, $e->getMessage());
        }
    }

    /**
     * Store a newly created favorite in storage.
     *
     * @param  StoreFavoriteRequest  $request
     * @return JsonResponse
     */
    public function store(StoreFavoriteRequest $request): JsonResponse {
        try {
            $validatedData = $request->validated();
            $favorite      = $this->favoriteService->createFavorite($request->user(), $validatedData);
            return Helper::jsonResponse(true, 'Favorite created successfully.', 201, new FavoriteResource($favorite));
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to create favorite.', 500, $e->getMessage());
        }
    }

    /**
     * Remove the specified favorite from storage.
     *
     * @param  Request  $request
     * @param  Favorite  $favorite
     * @return JsonResponse
     */
    public function destroy(Request $request, Favorite $favorite): JsonResponse {
        try {
            if (!$this->favoriteService->deleteFavorite($favorite, $request->user())) {
                return Helper::jsonResponse(false, 'Unauthorized or deletion failed.', 403);
            }
            return Helper::jsonResponse(true, 'Favorite removed successfully.', 200);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to delete favorite.', 500, $e->getMessage());
        }
    }

    /**
     * Toggle the "is_favorite" flag for a given favorite.
     *
     * @param  Request  $request
     * @param  Favorite  $favorite
     * @return JsonResponse
     */
    public function toggle(Request $request, Favorite $favorite): JsonResponse {
        try {
            $updatedFavorite = $this->favoriteService->toggleFavorite($favorite, $request->user());
            return Helper::jsonResponse(true, 'Favorite toggled successfully.', 200);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to toggle favorite.', 500, $e->getMessage());
        }
    }
}
