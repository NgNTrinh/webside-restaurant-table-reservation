@extends('layout')

@section('content')

{{-- Banner nhỏ gọn --}}
<div class="compact-banner">
    <div class="container">
        <h1>Khám phá nhà hàng tuyệt vời</h1>
        <p class="mb-0" style="opacity: 0.9;">Đặt bàn dễ dàng, nhanh chóng</p>
    </div>
</div>

{{-- Thanh tìm kiếm và lọc nổi bật --}}
<div class="search-hero">
    <div class="container">
        <form method="GET" action="{{ route('trang_chu') }}" class="search-box" id="filterForm">
            <div class="row g-3">
                {{-- Tìm kiếm theo tên --}}
                <div class="col-md-12">
                    <label class="form-label fw-semibold mb-2">
                        <i class="fas fa-search me-2 text-primary"></i>Tìm nhà hàng
                    </label>
                    <input
                        type="text"
                        name="keyword"
                        class="form-control form-control-lg"
                        placeholder="Nhập tên nhà hàng bạn muốn tìm..."
                        value="{{ request('keyword') }}"
                    >
                </div>
                
                {{-- Bộ lọc --}}
                <div class="col-md-12">
                    <div class="card border-0 shadow-sm" style="border-radius: var(--border-radius);">
                        <div class="card-body p-3">
                            <label class="form-label fw-semibold mb-3">
                                <i class="fas fa-filter me-2 text-primary"></i>Bộ lọc
                            </label>
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label small">Danh mục nhà hàng</label>
                                    <select name="category_id" class="form-select">
                                        <option value="">Tất cả danh mục</option>
                                        @foreach($allCategories as $category)
                                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small">Danh mục món ăn</label>
                                    <select name="food_category_id" class="form-select">
                                        <option value="">Tất cả danh mục món ăn</option>
                                        @foreach($foodCategories as $foodCategory)
                                            <option value="{{ $foodCategory->id }}" {{ request('food_category_id') == $foodCategory->id ? 'selected' : '' }}>
                                                {{ $foodCategory->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small">Trạng thái</label>
                                    <select name="status" class="form-select">
                                        <option value="">Tất cả</option>
                                        <option value="mo_cua" {{ request('status') == 'mo_cua' ? 'selected' : '' }}>Đang mở cửa</option>
                                        <option value="dong_cua" {{ request('status') == 'dong_cua' ? 'selected' : '' }}>Tạm ngưng</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small">Địa chỉ</label>
                                    <input
                                        type="text"
                                        name="address"
                                        class="form-control"
                                        placeholder="Nhập địa chỉ..."
                                        value="{{ request('address') }}"
                                    >
                                </div>
                            </div>
                            <div class="row g-2 mt-3">
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-search me-2"></i>Áp dụng bộ lọc
                                    </button>
                                </div>
                                <div class="col-md-6">
                                    <a href="{{ route('trang_chu') }}" class="btn btn-outline-secondary w-100">
                                        <i class="fas fa-redo me-2"></i>Xóa bộ lọc
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            @if(request()->anyFilled(['keyword', 'category_id', 'food_category_id', 'status', 'address']))
                <div class="mt-3">
                    <div class="alert alert-info mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Đang lọc:</strong>
                        @if(request('keyword'))
                            <span class="badge bg-primary me-1">Tên: {{ request('keyword') }}</span>
                        @endif
                        @if(request('category_id'))
                            @php
                                $selectedCategory = $allCategories->firstWhere('id', request('category_id'));
                            @endphp
                            @if($selectedCategory)
                                <span class="badge bg-primary me-1">Danh mục: {{ $selectedCategory->title }}</span>
                            @endif
                        @endif
                        @if(request('food_category_id'))
                            @php
                                $selectedFoodCategory = $foodCategories->firstWhere('id', request('food_category_id'));
                            @endphp
                            @if($selectedFoodCategory)
                                <span class="badge bg-success me-1">Danh mục món ăn: {{ $selectedFoodCategory->name }}</span>
                            @endif
                        @endif
                        @if(request('status'))
                            <span class="badge bg-primary me-1">Trạng thái: {{ request('status') == 'mo_cua' ? 'Đang mở cửa' : 'Tạm ngưng' }}</span>
                        @endif
                        @if(request('address'))
                            <span class="badge bg-primary me-1">Địa chỉ: {{ request('address') }}</span>
                        @endif
                    </div>
                </div>
            @endif
        </form>
    </div>
</div>

{{-- Danh sách nhà hàng --}}
<div class="container section-padding">
    @foreach ($category_parent as $key => $cate_parent)
        @php
            // Đếm số nhà hàng trong danh mục này
            $restaurantsInCategory = $restaurants->filter(function($restaurant) use ($cate_parent) {
                return $restaurant->category && $restaurant->category->category_parent == $cate_parent->id;
            });
        @endphp
        
        @if($restaurantsInCategory->count() > 0)
        <div class="mb-5">
            <div class="d-flex align-items-center mb-4">
                <div class="flex-grow-1">
                    <h2 class="fw-bold mb-1" style="font-size: 2rem; color: var(--text-dark);">
                        {{ $cate_parent->title }}
                    </h2>
                    <p class="text-muted mb-0">Khám phá các nhà hàng {{ strtolower($cate_parent->title) }} hàng đầu</p>
                </div>
            </div>

            <div class="row g-4">
                @foreach ($restaurants as $restaurant)
                    @if ($restaurant->category && $restaurant->category->category_parent == $cate_parent->id)
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <div class="restaurant-card card">
                                <a href="{{ route('chi-tiet-restaurant',[$restaurant->slug]) }}" class="text-decoration-none">
                                    <img src="{{ asset('/uploads/restaurants/' . $restaurant->image) }}"
                                        alt="{{ $restaurant->title }}"
                                        onerror="this.src='https://via.placeholder.com/400x280?text=No+Image'">
                                </a>
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <a href="{{ route('chi-tiet-restaurant',[$restaurant->slug]) }}">
                                            {{ $restaurant->title }}
                                        </a>
                                    </h5>
                                    
                                    <div class="restaurant-info">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <span>{{ $restaurant->address }}</span>
                                    </div>
                                    
                                    <div class="restaurant-info">
                                        <i class="fas fa-clock"></i>
                                        <span>{{ $restaurant->open_time }} - {{ $restaurant->close_time }}</span>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div>
                                            @if($restaurant->status == 'mo_cua')
                                                <span class="status-badge status-open">
                                                    <i class="fas fa-check-circle me-1"></i>Đang hoạt động
                                                </span>
                                            @else
                                                <span class="status-badge status-closed">
                                                    <i class="fas fa-times-circle me-1"></i>Tạm ngưng
                                                </span>
                                            @endif
                                        </div>
                                        <a href="{{ route('chi-tiet-restaurant',[$restaurant->slug]) }}" 
                                           class="btn btn-primary btn-sm">
                                            <i class="fas fa-arrow-right me-1"></i>Xem chi tiết
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
        @endif
    @endforeach
    
    {{-- Hiển thị thông báo nếu không có nhà hàng nào sau khi lọc --}}
    @php
        $hasAnyRestaurant = false;
        foreach ($category_parent as $cate_parent) {
            $count = $restaurants->filter(function($restaurant) use ($cate_parent) {
                return $restaurant->category && $restaurant->category->category_parent == $cate_parent->id;
            })->count();
            if ($count > 0) {
                $hasAnyRestaurant = true;
                break;
            }
        }
    @endphp
    
    @if(!$hasAnyRestaurant)
        <div class="text-center py-5">
            <i class="fas fa-utensils" style="font-size: 4rem; color: var(--text-muted); opacity: 0.3;"></i>
            <h3 class="mt-3 mb-2" style="color: var(--text-muted);">Không tìm thấy nhà hàng</h3>
            <p class="text-muted">Không có nhà hàng nào phù hợp với bộ lọc của bạn</p>
            <a href="{{ route('trang_chu') }}" class="btn btn-primary mt-3">
                <i class="fas fa-redo me-2"></i>Xóa bộ lọc
            </a>
        </div>
    @endif
</div>

@endsection
