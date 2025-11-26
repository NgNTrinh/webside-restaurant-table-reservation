@extends('layout')

@section('content')

{{-- Banner nhỏ gọn --}}
<div class="compact-banner">
    <div class="container">
        <h1>{{ $category->title }}</h1>
        <p class="mb-0" style="opacity: 0.9;">Khám phá các nhà hàng {{ strtolower($category->title) }} hàng đầu</p>
    </div>
</div>

{{-- Bộ lọc --}}
<div class="container section-padding">
    <div class="card border-0 shadow-sm mb-4" style="border-radius: var(--border-radius);">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('restaurant', $category->slug) }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">
                        <i class="fas fa-search me-1"></i>Tìm kiếm
                    </label>
                    <input
                        type="text"
                        name="keyword"
                        class="form-control"
                        placeholder="Nhập tên nhà hàng..."
                        value="{{ request('keyword') }}"
                    >
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">
                        <i class="fas fa-utensils me-1"></i>Danh mục món ăn
                    </label>
                    <select name="food_category_id" class="form-select">
                        <option value="">Tất cả</option>
                        @foreach($foodCategories as $foodCategory)
                            <option value="{{ $foodCategory->id }}" {{ request('food_category_id') == $foodCategory->id ? 'selected' : '' }}>
                                {{ $foodCategory->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">
                        <i class="fas fa-toggle-on me-1"></i>Trạng thái
                    </label>
                    <select name="status" class="form-select">
                        <option value="">Tất cả</option>
                        <option value="mo_cua" {{ request('status') == 'mo_cua' ? 'selected' : '' }}>Đang mở cửa</option>
                        <option value="dong_cua" {{ request('status') == 'dong_cua' ? 'selected' : '' }}>Tạm ngưng</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">
                        <i class="fas fa-map-marker-alt me-1"></i>Địa chỉ
                    </label>
                    <input
                        type="text"
                        name="address"
                        class="form-control"
                        placeholder="Nhập địa chỉ..."
                        value="{{ request('address') }}"
                    >
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter me-1"></i>Lọc
                    </button>
                </div>
            </form>
            @if(request()->anyFilled(['keyword', 'food_category_id', 'status', 'address']))
                <div class="mt-3">
                    <div class="alert alert-info mb-2">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Đang lọc:</strong>
                        @if(request('keyword'))
                            <span class="badge bg-primary me-1">Tên: {{ request('keyword') }}</span>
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
                    <a href="{{ route('restaurant', $category->slug) }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-times me-1"></i>Xóa bộ lọc
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Danh sách nhà hàng --}}
<div class="container section-padding">
    @if($restaurants->count() > 0)
        <div class="row g-4">
            @foreach ($restaurants as $key => $restaurant)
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
            @endforeach
        </div>
    @else
        <div class="text-center py-5">
            <i class="fas fa-utensils" style="font-size: 4rem; color: var(--text-muted); opacity: 0.3;"></i>
            <h3 class="mt-3 mb-2" style="color: var(--text-muted);">Chưa có nhà hàng</h3>
            <p class="text-muted">Hiện tại chưa có nhà hàng trong danh mục này</p>
            <a href="{{ route('trang_chu') }}" class="btn btn-primary mt-3">
                <i class="fas fa-arrow-left me-2"></i>Quay về trang chủ
            </a>
        </div>
    @endif
</div>

@endsection
