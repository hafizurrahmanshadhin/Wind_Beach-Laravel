<?php

namespace App\Services\Api\Favorite;

use App\Models\Favorite;
use App\Models\User;
use Exception;
use Illuminate\Database\Eloquent\Collection;

class FavoriteService {
    /**
     * Get all favorites for the given user.
     *
     * @param  User $user
     * @return Collection
     */
    public function getFavorites($user) {
        try {
            return $user->favorites;
        } catch (Exception $e) {
            throw new Exception('Error retrieving favorites: ' . $e->getMessage());
        }
    }

    /**
     * Create a new favorite for the given user with validated data.
     *
     * @param  User $user
     * @param  array $data
     * @return Favorite
     */
    public function createFavorite($user, array $data) {
        try {
            $data['is_favorite'] = $data['is_favorite'] ?? true;
            return $user->favorites()->create($data);
        } catch (Exception $e) {
            throw new Exception('Error creating favorite: ' . $e->getMessage());
        }
    }

    /**
     * Delete the favorite if the user is authorized.
     *
     * @param  Favorite $favorite
     * @param  User  $user
     * @return bool
     */
    public function deleteFavorite($favorite, $user) {
        if ($favorite->user_id !== $user->id) {
            return false;
        }

        try {
            $favorite->delete();
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Toggle the is_favorite flag for the favorite.
     *
     * @param  Favorite $favorite
     * @param  User $user
     * @return Favorite
     */
    public function toggleFavorite($favorite, $user) {
        if ($favorite->user_id !== $user->id) {
            throw new Exception('Unauthorized.');
        }

        try {
            $favorite->is_favorite = !$favorite->is_favorite;
            $favorite->save();
            return $favorite;
        } catch (Exception $e) {
            throw new Exception('Error toggling favorite: ' . $e->getMessage());
        }
    }
}
