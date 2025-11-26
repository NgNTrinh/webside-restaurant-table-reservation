<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    // Redirect sau đăng nhập
    protected $redirectTo = '/trang_chu';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    // ✅ Ghi đè hành vi logout để chuyển hướng về trang chủ
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/trang_chu'); // hoặc route('trang_chu')
    }
    protected function authenticated(Request $request, $user)
{
    // Kiểm tra nếu user không có role, mặc định là customer
    if (!$user->role) {
        $user->role = 'customer';
        $user->save();
    }

    if ($user->role == 'admin') {
        return redirect('/restaurants');
    } elseif ($user->role == 'restaurant') {
        return redirect('/my-restaurants');
    } else {
        return redirect('/trang_chu');
    }
}
}
