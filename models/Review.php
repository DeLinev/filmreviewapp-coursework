<?php

namespace models;

use classes\Core;
use classes\Model;
use Exception;
use models\User;

/**
 * @property int ReviewID
 * @property int FilmID
 * @property int UserID
 * @property int Rating
 * @property string ReviewText
 * @property string ReviewDate
 * @property int LikesCount
 */
class Review extends Model {
    public static string $primaryKey = 'ReviewID';
    public static string $tableName = 'reviews';

    public static function LikeReview(int $reviewId): bool
    {
        $currentUserId = User::GetCurrentUserId();
        if (!$currentUserId) {
            return false;
        }

        Core::getInstance()->DbContext->insert('reviewlikes', [
            'ReviewID' => $reviewId,
            'UserID' => $currentUserId
        ]);

        return true;
    }

    public static function UnLikeReview(int $reviewId): bool {
        $currentUserId = User::GetCurrentUserId();
        if (!$currentUserId) {
            return false;
        }

        Core::getInstance()->DbContext->delete('reviewlikes', [
            'ReviewID' => $reviewId,
            'UserID' => $currentUserId
        ]);

        return true;
    }

    public static function AddReview(int $filmId, int $rating, string $reviewText): ?int
    {
        $currentUserId = User::GetCurrentUserId();
        if (!$currentUserId) {
            return null;
        }

        $review = new Review();
        $review->FilmID = $filmId;
        $review->UserID = $currentUserId;
        $review->Rating = $rating;
        $review->ReviewText = $reviewText;

        try {
            $review->save();
        }
        catch (Exception $e) {
            return null;
        }

        return Core::getInstance()->DbContext->getLastInsertedId();
    }
}