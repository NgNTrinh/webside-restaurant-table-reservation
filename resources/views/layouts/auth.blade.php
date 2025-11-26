<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Chuyên đặt bàn, món ăn trong nước, nước ngoài. Dịch vụ hạng sang; tốt nhất thị trường.">
    <meta name="keywords" content="Vietnam" >
    <meta name="author" content="vietnam.net.vn">
    <meta property="og:site_name" content="App đặt bàn">
    <meta property="og:title" content="App đặt bàn">
    <meta property="og:description" content="">
    <meta property="og:url" content="">
    <meta property="og:type" content="website">
    <title>App đặt bàn - Vietnam</title>
    <link rel="shortcut icon" href="{{ asset('frontend/images/favicon.ico') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <header class="modern-header" id="header-web">
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center" href="{{ route('trang_chu') }}">
                    <i class="fas fa-utensils text-primary me-2" style="font-size: 28px;"></i>
                    <span class="fw-bold" style="font-size: 24px; color: #0d6efd;">Đặt Bàn</span>
                </a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('trang_chu') }}">
                                <i class="fas fa-home me-1"></i> Trang chủ
                            </a>
                        </li>
                        @foreach ($categories as $cate)
                            @if ($cate->category_parent == 0)
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown{{ $cate->id }}" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        {{ $cate->title }}
                                    </a>
                                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown{{ $cate->id }}">
                                        @foreach ($categories as $sub_cate)
                                            @if ($sub_cate->category_parent == $cate->id)
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('restaurant', [$sub_cate->slug]) }}">
                                                        <i class="fas fa-map-marker-alt me-2 text-primary"></i>{{ $sub_cate->title }}
                                                    </a>
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                    
                    <div class="d-flex align-items-center gap-3">
                        @guest
                            <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm rounded-pill px-4">
                                <i class="fas fa-sign-in-alt me-1"></i> Đăng nhập
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-primary btn-sm rounded-pill px-4">
                                <i class="fas fa-user-plus me-1"></i> Đăng ký
                            </a>
                        @else
                            <div class="dropdown">
                                <a class="btn btn-outline-primary btn-sm rounded-pill px-4 dropdown-toggle" href="#" role="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-user me-1"></i> {{ Auth::user()->name }}
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                    @php
                                        $role = Auth::user()->role ?? null;
                                    @endphp
                                    @if(in_array($role, ['admin', 'restaurant']))
                                        <li><a class="dropdown-item" href="{{ route('home') }}"><i class="fas fa-tachometer-alt me-2"></i> Trang quản lý</a></li>
                                    @endif
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                            <i class="fas fa-sign-out-alt me-2"></i> Đăng xuất
                                        </a>
                                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                            @csrf
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        @endguest
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <div class="auth-content-wrapper">
        @yield('content')
    </div>

    <style>
        :root {
            --primary-color: #0d6efd;
            --primary-hover: #0b5ed7;
            --white: #ffffff;
            --light-bg: #f8f9fa;
            --text-dark: #212529;
            --text-muted: #6c757d;
            --border-radius: 12px;
            --shadow-sm: 0 2px 4px rgba(0,0,0,0.08);
            --shadow-md: 0 4px 6px rgba(0,0,0,0.1);
            --shadow-lg: 0 10px 25px rgba(0,0,0,0.15);
        }

        * {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            background-color: var(--white);
        }
        
        body {
            display: flex;
            flex-direction: column;
        }
        
        .modern-header {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: var(--white);
            box-shadow: var(--shadow-sm);
        }

        .modern-header .nav-link {
            color: var(--text-dark) !important;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .modern-header .nav-link:hover {
            color: var(--primary-color) !important;
        }

        .btn {
            border-radius: 10px;
            font-weight: 500;
        }

        .auth-content-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
    </style>
</body>
</html>

