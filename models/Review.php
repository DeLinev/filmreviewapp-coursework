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

        $review = Review::findById($reviewId);
        if (!$review)
            return false;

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

        $review = Review::findById($reviewId);
        if (!$review)
            return false;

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

    public static function UpdateReview(int $reviewId, int $rating, string $reviewText): array
    {
        $currentUserId = User::GetCurrentUserId();
        if (!$currentUserId) {
            return ['isSuccess' => false, 'description' => 'User is not logged in'];
        }

        $review = self::GetReviewById($reviewId);

        if ($review->UserID != $currentUserId) {
            return ['isSuccess' => false, 'description' => 'Review does not belong to you'];
        }

        $review->Rating = $rating;
        $review->ReviewText = $reviewText;

        try {
            $review->save();
        }
        catch (Exception $e) {
            return ['isSuccess' => false, 'description' => 'Error updating review', 'error' => $e->getMessage()];
        }

        return ['isSuccess' => true];
    }

    public static function GetReviewById(int $reviewId): ?Review {
        $reviewData = self::findById($reviewId);
        $review = new Review();
        $review->ReviewID = $reviewData['ReviewID'];
        $review->ReviewText = $reviewData['ReviewText'];
        $review->ReviewDate = $reviewData['ReviewDate'];
        $review->Rating = $reviewData['Rating'];
        $review->FilmID = $reviewData['FilmID'];
        $review->LikesCount = $reviewData['LikesCount'];
        $review->UserID = $reviewData['UserID'];
        return $review;
    }
}