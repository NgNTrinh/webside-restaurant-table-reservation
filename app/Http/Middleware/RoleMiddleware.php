<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle($request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();

        // Kiểm tra nếu user không có role
        if (!$user->role) {
            abort(403, 'Tài khoản của bạn chưa được phân quyền. Vui lòng liên hệ quản trị viên.');
        }

        // Nếu user có vai trò trong danh sách roles được phép
        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        abort(403, 'Bạn không có quyền truy cập.');
    }
}
