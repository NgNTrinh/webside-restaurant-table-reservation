<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckReservationRole
{
    /**
     * Handle an incoming request.
     * Cho phép admin và customer đặt bàn, không cho restaurant
     */
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        // Kiểm tra nếu user không có role
        if (!$user || !$user->role) {
            return redirect()->route('login')->with('error', 'Bạn cần đăng nhập để đặt bàn.');
        }

        // Chặn restaurant đặt bàn
        if ($user->role === 'restaurant') {
            return redirect()->back()->with('error', 'Tài khoản nhà hàng không thể đặt bàn. Vui lòng sử dụng tài khoản khách hàng.');
        }

        // Cho phép admin và customer
        if (in_array($user->role, ['admin', 'customer'])) {
            return $next($request);
        }

        // Các role khác không được phép
        return redirect()->back()->with('error', 'Bạn không có quyền đặt bàn.');
    }
}





