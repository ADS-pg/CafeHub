<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class PublicReviewController extends Controller
{
    public function index()
    {
        // Получение опубликованных отзывов
        $reviewsQuery = Review::where('is_published', true);

        // Рассчет статистики для пагинации
        $totalReviews = $reviewsQuery->count();
        $averageRating = $reviewsQuery->avg('rating');

        $ratingDistribution = [];
        if ($totalReviews > 0) {
            for ($i = 5; $i >= 1; $i--) {
                $count = Review::where('is_published', true)->where('rating', $i)->count();
                $ratingDistribution[$i] = [
                    'count' => $count,
                    'percentage' => round(($count / $totalReviews) * 100)
                ];
            } 
        } 

        // Получение отзывов с пагинацией
        $reviews = $reviewsQuery->latest()->paginate(10);

        return view('reviews', compact('reviews', 'averageRating', 'totalReviews', 'ratingDistribution'));
    }
}
