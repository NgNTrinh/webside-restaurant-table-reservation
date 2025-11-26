<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Restaurant;
use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Lưu đánh giá nhà hàng
     * Chỉ cho phép khách hàng đã có đơn hàng hoàn thành
     */
    public function store(Request $request, $restaurantId)
    {
        // Kiểm tra đăng nhập
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Bạn cần đăng nhập để đánh giá.');
        }

        $user = Auth::user();

        // Chỉ cho phép customer đánh giá
        if ($user->role !== 'customer') {
            return redirect()->back()->with('error', 'Chỉ khách hàng mới có thể đánh giá nhà hàng.');
        }

        $restaurant = Restaurant::findOrFail($restaurantId);

        // Kiểm tra xem user đã có đơn hàng hoàn thành chưa
        $completedReservation = Reservation::where('restaurant_id', $restaurantId)
            ->where('user_id', $user->id)
            ->where('status', 'Hoàn thành')
            ->first();

        if (!$completedReservation) {
            return redirect()->back()->with('error', 'Bạn chỉ có thể đánh giá sau khi có đơn hàng đã hoàn thành tại nhà hàng này.');
        }

        // Kiểm tra xem user đã đánh giá nhà hàng này chưa
        $existingReview = Review::where('restaurant_id', $restaurantId)
            ->where('user_id', $user->id)
            ->first();

        if ($existingReview) {
            return redirect()->back()->with('error', 'Bạn đã đánh giá nhà hàng này rồi. Bạn có thể chỉnh sửa đánh giá của mình.');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ], [
            'rating.required' => 'Vui lòng chọn số sao đánh giá.',
            'rating.min' => 'Số sao phải từ 1 đến 5.',
            'rating.max' => 'Số sao phải từ 1 đến 5.',
            'comment.max' => 'Bình luận không được vượt quá 1000 ký tự.',
        ]);

        Review::create([
            'restaurant_id' => $restaurantId,
            'user_id' => $user->id,
            'reservation_id' => $completedReservation->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        return redirect()->back()->with('success', 'Cảm ơn bạn đã đánh giá nhà hàng!');
    }

    /**
     * Cập nhật đánh giá
     */
    public function update(Request $request, $id)
    {
        $review = Review::findOrFail($id);
        $user = Auth::user();

        // Chỉ cho phép user sở hữu đánh giá mới được cập nhật
        if ($review->user_id !== $user->id) {
            return redirect()->back()->with('error', 'Bạn không có quyền chỉnh sửa đánh giá này.');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ], [
            'rating.required' => 'Vui lòng chọn số sao đánh giá.',
            'rating.min' => 'Số sao phải từ 1 đến 5.',
            'rating.max' => 'Số sao phải từ 1 đến 5.',
            'comment.max' => 'Bình luận không được vượt quá 1000 ký tự.',
        ]);

        $review->update([
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        return redirect()->back()->with('success', 'Đánh giá đã được cập nhật!');
    }

    /**
     * Xóa đánh giá
     */
    public function destroy($id)
    {
        $review = Review::findOrFail($id);
        $user = Auth::user();

        // Chỉ cho phép user sở hữu đánh giá hoặc admin mới được xóa
        if ($review->user_id !== $user->id && $user->role !== 'admin') {
            return redirect()->back()->with('error', 'Bạn không có quyền xóa đánh giá này.');
        }

        $review->delete();

        return redirect()->back()->with('success', 'Đánh giá đã được xóa!');
    }
}

