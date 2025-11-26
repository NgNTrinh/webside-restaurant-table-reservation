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
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" rel="stylesheet">
    <link href="{{ asset('frontend/css/owl.carousel.css') }}" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
    <script src="{{ asset('frontend/js/owl.carousel.min.js') }}"></script>
    <!-- JSON-LD for Article -->
    <script type="application/ld+json">
    {
        "@context": "http://schema.org",
        "@type": "Article",
        "name": "THƯỢNG",
        "author": {
            "@type": "Person",
            "name": "–"
        },
        "image": "https://vietnamtourism.net.vn/frontend/images/event/tet.png"
    }
    </script>
    <!-- JSON-LD for LocalBusiness -->
    <script type="application/ld+json">
    {
        "@context": "http://schema.org",
        "@type": "LocalBusiness",
        "name": "VietnamTravel",
        "email": "vietnam1234@gmail.com",
        "contactPoint": {
            "@type": "ContactPoint",
            "areaServed": "Worldwide"
        }
    }
    </script>
</head>
<body>
    <!-- Facebook SDK -->
    <script>
        window.fbAsyncInit = function() {
            FB.init({
                appId: '238563550019858',
                autoLogAppEvents: true,
                xfbml: true,
                version: 'v2.12'
            });
        };
        (function(d, s, id) {
            var js, fjs = d.getElementsByTagName(s)[0];
            if (d.getElementById(id)) return;
            js = d.createElement(s); js.id = id;
            js.src = "https://connect.facebook.net/vi_VN/sdk/xfbml.customerchat.js";
            fjs.parentNode.insertBefore(js, fjs);
        }(document, 'script', 'facebook-jssdk'));
    </script>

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
                                    @if($role === 'customer')
                                        <li><a class="dropdown-item" href="{{ route('my-reservations') }}"><i class="fas fa-clipboard-list me-2"></i> Đơn đặt bàn của tôi</a></li>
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

    @yield('content')

    <footer class="bg-light py-5 mt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <h5 class="fw-bold mb-3">
                        <i class="fas fa-utensils text-primary me-2"></i>Đặt Bàn
                    </h5>
                    <p class="text-muted mb-3">Hệ thống đặt bàn nhà hàng uy tín, nhanh chóng và tiện lợi.</p>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-primary"><i class="fab fa-facebook-f fa-lg"></i></a>
                        <a href="#" class="text-primary"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="#" class="text-primary"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="#" class="text-primary"><i class="fab fa-linkedin fa-lg"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h6 class="fw-bold mb-3">Liên hệ</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-map-marker-alt text-primary me-2"></i>
                            <small class="text-muted">Quy Nhơn, Bình Định</small>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-phone text-primary me-2"></i>
                            <small class="text-muted">0913 073 026</small>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-envelope text-primary me-2"></i>
                            <small class="text-muted">vietnam1234@gmail.com</small>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h6 class="fw-bold mb-3">Về chúng tôi</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ route('trang_chu') }}" class="text-muted text-decoration-none">Trang chủ</a></li>
                        <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Giới thiệu</a></li>
                        <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Điều khoản</a></li>
                        <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Chính sách</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h6 class="fw-bold mb-3">Phương thức thanh toán</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-check text-primary me-2"></i><small class="text-muted">Thanh toán trực tiếp</small></li>
                        <li class="mb-2"><i class="fas fa-check text-primary me-2"></i><small class="text-muted">Chuyển khoản</small></li>
                        <li class="mb-2"><i class="fas fa-check text-primary me-2"></i><small class="text-muted">Cổng thanh toán online</small></li>
                    </ul>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p class="text-muted mb-0">
                    <small>&copy; {{ date('Y') }} Đặt Bàn. Tất cả quyền được bảo lưu.</small>
                </p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        $(document).ready(function() {
            // Owl Carousel cho gallery
            if ($(".owl-gallery-restaurant").length) {
                $(".owl-gallery-restaurant").owlCarousel({
                    items: 1,
                    loop: true,
                    autoplay: true,
                    autoplayTimeout: 3000,
                    autoplayHoverPause: true,
                    nav: true,
                    navText: ['<i class="fas fa-chevron-left"></i>', '<i class="fas fa-chevron-right"></i>'],
                    dots: true
                });
            }
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            jQuery('a[href*="tel:"]').on('click', function() {
                gtag('event', 'conversion', {'send_to': 'AW-882166916/ExQfCPj98KIBEISZ06QD'});
            });
        });
    </script>
    <style>
        :root {
            --primary-color: #0d6efd;
            --primary-hover: #0b5ed7;
            --secondary-color: #6c757d;
            --success-color: #198754;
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

        body {
            background-color: var(--white);
            color: var(--text-dark);
            line-height: 1.6;
        }

        /* Modern Header Sticky */
        .modern-header {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: var(--white);
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
        }

        .modern-header .navbar {
            padding: 1rem 0;
        }

        .modern-header .nav-link {
            color: var(--text-dark) !important;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            transition: color 0.3s ease;
        }

        .modern-header .nav-link:hover {
            color: var(--primary-color) !important;
        }

        .modern-header .dropdown-menu {
            border: none;
            box-shadow: var(--shadow-md);
            border-radius: var(--border-radius);
            padding: 0.5rem 0;
            margin-top: 0.5rem;
        }

        .modern-header .dropdown-item {
            padding: 0.75rem 1.5rem;
            transition: all 0.2s ease;
        }

        .modern-header .dropdown-item:hover {
            background-color: var(--light-bg);
            color: var(--primary-color);
        }

        /* Buttons */
        .btn {
            border-radius: 10px;
            font-weight: 500;
            padding: 0.5rem 1.5rem;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-outline-primary {
            color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-outline-primary:hover {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            transform: translateY(-2px);
        }

        /* Card Modern Style */
        .restaurant-card {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
            overflow: hidden;
            height: 100%;
            background: var(--white);
        }

        .restaurant-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
        }

        .restaurant-card img {
            width: 100%;
            height: 280px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .restaurant-card:hover img {
            transform: scale(1.05);
        }

        .restaurant-card .card-body {
            padding: 1.5rem;
        }

        .restaurant-card .card-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 1rem;
        }

        .restaurant-card .card-title a {
            color: var(--text-dark);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .restaurant-card .card-title a:hover {
            color: var(--primary-color);
        }

        .restaurant-info {
            display: flex;
            align-items: center;
            margin-bottom: 0.75rem;
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        .restaurant-info i {
            color: var(--primary-color);
            width: 20px;
            margin-right: 0.5rem;
        }

        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .status-open {
            background-color: #d1e7dd;
            color: var(--success-color);
        }

        .status-closed {
            background-color: #f8d7da;
            color: #dc3545;
        }

        /* Search Bar */
        .search-hero {
            background: linear-gradient(135deg, var(--primary-color) 0%, #0056b3 100%);
            padding: 3rem 0;
            margin-bottom: 3rem;
        }

        .search-box {
            background: var(--white);
            border-radius: var(--border-radius);
            padding: 1.5rem;
            box-shadow: var(--shadow-lg);
            max-width: 800px;
            margin: 0 auto;
        }

        .search-box input {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 0.75rem 1.25rem;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .search-box input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
            outline: none;
        }

        /* Banner Compact */
        .compact-banner {
            background: linear-gradient(135deg, var(--primary-color) 0%, #0056b3 100%);
            padding: 2rem 0;
            text-align: center;
            color: var(--white);
        }

        .compact-banner h1 {
            font-size: 2rem;
            font-weight: 700;
            margin: 0;
        }

        /* Spacing */
        .section-padding {
            padding: 4rem 0;
        }

        /* Breadcrumb */
        .breadcrumb {
            background: transparent;
            padding: 0;
            margin: 0;
        }

        .breadcrumb-item a {
            color: var(--primary-color);
            text-decoration: none;
        }

        .breadcrumb-item.active {
            color: var(--text-muted);
        }

        /* Nav Tabs Modern */
        .nav-tabs {
            border-bottom: 2px solid #e9ecef;
        }

        .nav-tabs .nav-link {
            border: none;
            color: var(--text-muted);
            font-weight: 500;
            padding: 1rem 1.5rem;
            transition: all 0.3s ease;
        }

        .nav-tabs .nav-link:hover {
            color: var(--primary-color);
            background-color: var(--light-bg);
        }

        .nav-tabs .nav-link.active {
            color: var(--primary-color);
            background-color: transparent;
            border-bottom: 3px solid var(--primary-color);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .restaurant-card img {
                height: 220px;
            }

            .search-hero {
                padding: 2rem 0;
            }

            .compact-banner h1 {
                font-size: 1.5rem;
            }

            .nav-tabs .nav-link {
                padding: 0.75rem 1rem;
                font-size: 0.9rem;
            }
        }
    </style>
</body>
</html>