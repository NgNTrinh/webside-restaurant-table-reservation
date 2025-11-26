<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Restaurant;

class CheckRoleOrOwner
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        // Kiểm tra nếu user không có role
        if (!$user || !$user->role) {
            abort(403, 'Tài khoản của bạn chưa được phân quyền. Vui lòng liên hệ quản trị viên.');
        }

        // Cho phép admin thao tác toàn bộ
        if ($user->role === 'admin') {
            return $next($request);
        }

        // Nếu là restaurant
        if ($user->role === 'restaurant') {
            // Cho phép truy cập my-restaurants và index (controller sẽ tự filter)
            if ($request->routeIs('restaurants.my') || $request->routeIs('restaurants.index')) {
                return $next($request);
            }

            // Cho phép create (restaurant có thể tạo nhà hàng mới)
            if ($request->routeIs('restaurants.create') || $request->routeIs('restaurants.store')) {
                return $next($request);
            }

            // Lấy param id của nhà hàng
            $restaurantId = $request->route('restaurant') ?? $request->route('id');

            if ($restaurantId) {
                $restaurant = Restaurant::find($restaurantId);
                if ($restaurant && $restaurant->user_id == $user->id) {
                    return $next($request);
                }
            }

            // Nếu không đúng owner hoặc không có id hợp lệ thì abort
            abort(403, 'Không có quyền truy cập');
        }

        // Các role khác mặc định không được phép
        abort(403, 'Không có quyền truy cập');
    }
}
