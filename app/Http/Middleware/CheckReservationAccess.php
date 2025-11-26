<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckReservationAccess
{
    public function handle(Request $request, Closure $next)
    {
        $reservation = $request->route('reservation');
        $user = Auth::user();

        if (!$reservation) {
            abort(404, 'Đơn đặt bàn không tồn tại.');
        }

        // Admin toàn quyền
        if ($user->hasRole('admin')) {
            return $next($request);
        }

        // Khách chỉ được xem đơn của mình
        if ($user->hasRole('customer') && $reservation->user_id === $user->id) {
            return $next($request);
        }

        // Nhà hàng chỉ được xem đơn của nhà hàng mình
        if (
            $user->hasRole('restaurant') &&
            $reservation->restaurant &&
            $reservation->restaurant->user_id === $user->id
        ) {
            return $next($request);
        }

        abort(403, 'Bạn không có quyền truy cập đơn đặt bàn này.');
    }
}
