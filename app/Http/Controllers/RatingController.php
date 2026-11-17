<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RatingController extends Controller
{
    public function store(Request $request, $productId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
        ]);

        Rating::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'product_id' => $productId,
            ],
            [
                'rating' => $request->rating,
            ]
        );

        $product = Product::findOrFail($productId);
        $avgRating = $product->ratings()->avg('rating') ?? 0;
        $ratingCount = $product->ratings()->count();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you for your rating!',
                'avgRating' => $avgRating,
                'ratingCount' => $ratingCount
            ]);
        }

        return back()->with('success', 'Thank you for your rating!');
    }
}
