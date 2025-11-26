<?php

if (!function_exists('restaurant_list_route')) {
    /**
     * Trả về route phù hợp với role của user
     * Admin -> restaurants.index
     * Restaurant -> restaurants.my
     * 
     * @return string
     */
    function restaurant_list_route()
    {
        $user = auth()->user();
        
        // Kiểm tra user tồn tại và có role
        if ($user && isset($user->role) && $user->role === 'admin') {
            return route('restaurants.index');
        }
        
        // Mặc định trả về route my restaurants (hoặc index nếu chưa đăng nhập)
        if ($user) {
            return route('restaurants.my');
        }
        
        // Nếu chưa đăng nhập, trả về route login
        return route('login');
    }
}

