<aside class="main-sidebar">
    <!-- Brand -->
    <div class="brand-link">
        <i class="fas fa-utensils" style="font-size:1.1rem;color:#fff;"></i>
        <span class="brand-text">Quản trị</span>
    </div>

    <div class="sidebar">
        <div class="user-panel">
            <div class="image">
                <img src="{{ asset('backend/imgs/user2-160x160.jpg') }}" alt="Avatar">
            </div>
            <div class="info">
                <a href="#">{{ Auth::user() ? Auth::user()->name : 'Khách' }}</a>
            </div>
        </div>



        <nav class="mt-1 px-2">
            <h6 class="text-uppercase text-muted small px-2">Tổng quan</h6>
            <ul class="nav flex-column mb-3">
                <li class="nav-item">
                    <a href="{{ route('home') }}" class="nav-link {{ Request::is('home') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
            </ul>

            <h6 class="text-uppercase text-muted small px-2">Quản lý nội dung</h6>
            <ul class="nav flex-column mb-3">
                @auth
                @if(auth()->check() && auth()->user()->role === 'admin')
                <li class="nav-item">
                    <a href="{{ route('categories.index') }}" class="nav-link {{ Request::segment(1) == 'categories' ? 'active' : '' }}">
                        <i class="fas fa-list"></i>
                        <span>Danh mục</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('food-categories.index') }}" class="nav-link {{ Request::segment(1) == 'food-categories' ? 'active' : '' }}">
                        <i class="fas fa-tags"></i>
                        <span>Danh mục món ăn</span>
                    </a>
                </li>
                @endif

                @if(auth()->check() && (auth()->user()->role === 'admin' || auth()->user()->role === 'restaurant'))
                <li class="nav-item">
                    @php
                        $restaurantsHref = auth()->user()->role === 'admin' ? route('restaurants.index') : route('restaurants.my');
                    @endphp
                    <a href="{{ $restaurantsHref }}" class="nav-link {{ Request::segment(1)=='restaurants' ? 'active' : '' }}">
                        <i class="fas fa-store"></i>
                        <span>Nhà hàng</span>
                    </a>
                </li>
                @endif
                @endauth
            </ul>

            <h6 class="text-uppercase text-muted small px-2">Đặt bàn</h6>
            <ul class="nav flex-column mb-3">
                <li class="nav-item">
                    <a href="{{ route('reservations.index') }}" class="nav-link {{ Request::segment(1)=='reservations' ? 'active' : '' }}">
                        <i class="fas fa-chair"></i>
                        <span>Đơn hàng</span>
                    </a>
                </li>
            </ul>

            @if(auth()->check() && auth()->user()->role === 'admin')
            <h6 class="text-uppercase text-muted small px-2">Quản lý hệ thống</h6>
            <ul class="nav flex-column mb-4">
                <li class="nav-item">
                    <a href="{{ route('users.index') }}" class="nav-link {{ Request::segment(1)=='users' ? 'active' : '' }}">
                        <i class="fas fa-users-cog"></i>
                        <span>Quản lý tài khoản</span>
                    </a>
                </li>
            </ul>
            @endif
        </nav>
    </div>
</aside>
