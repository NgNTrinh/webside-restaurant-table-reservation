<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Reservation;

class CheckReservationPermission
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();
        
        // Kiểm tra nếu user không có role
        if (!$user || !$user->role) {
            abort(403, 'Tài khoản của bạn chưa được phân quyền. Vui lòng liên hệ quản trị viên.');
        }

        $reservationId = $request->route('reservation') ?? $request->route('id');

        $reservation = Reservation::find($reservationId);
        if (!$reservation) {
            abort(404, 'Không tìm thấy đơn hàng');
        }

        // Admin có toàn quyền
        if ($user->role === 'admin') {
            return $next($request);
        }

        // Restaurant chỉ được xem/sửa đơn hàng của nhà hàng mình
        if ($user->role === 'restaurant') {
            // Kiểm tra xem đơn hàng có thuộc về nhà hàng của user không
            // Giả sử model Restaurant có user_id là owner
            if ($reservation->restaurant && $reservation->restaurant->user_id === $user->id) {
                return $next($request);
            }
        }

        // Customer chỉ được xem đơn hàng của mình
        if ($user->role === 'customer') {
            if ($reservation->user_id === $user->id) {
                return $next($request);
            }
        }

        abort(403, 'Không có quyền truy cập đơn hàng này');
    }
}


