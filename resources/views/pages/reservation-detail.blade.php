@extends('layout')

@section('content')

{{-- Breadcrumb --}}
<nav aria-label="breadcrumb" class="bg-light py-3">
    <div class="container">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('trang_chu') }}" class="text-decoration-none"><i class="fas fa-home me-1"></i>Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="{{ route('my-reservations') }}" class="text-decoration-none">Đơn đặt bàn của tôi</a></li>
            <li class="breadcrumb-item active">Chi tiết đơn hàng #{{ $reservation->id }}</li>
        </ol>
    </div>
</nav>

{{-- Banner --}}
<div class="compact-banner">
    <div class="container">
        <h1>Chi tiết đơn đặt bàn</h1>
        <p class="mb-0" style="opacity: 0.9;">Thông tin chi tiết về đơn đặt bàn của bạn</p>
    </div>
</div>

{{-- Nội dung --}}
<div class="container section-padding">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        {{-- Thông tin đặt bàn --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4" style="border-radius: var(--border-radius);">
                <div class="card-header bg-primary text-white" style="border-radius: var(--border-radius) var(--border-radius) 0 0;">
                    <h5 class="mb-0">
                        <i class="fas fa-calendar-alt me-2"></i>Thông tin đặt bàn
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                    <i class="fas fa-calendar"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Ngày đặt</small>
                                    <strong>{{ \Carbon\Carbon::parse($reservation->reservation_date)->format('d/m/Y') }}</strong>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Giờ đặt</small>
                                    <strong>{{ substr($reservation->reservation_time, 0, 5) }}</strong>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Số khách</small>
                                    <strong>{{ $reservation->guest_count }} người</strong>
                                </div>
                            </div>
                        </div>
                        @if($reservation->tables && $reservation->tables->count() > 0)
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                    <i class="fas fa-chair"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Bàn đã đặt</small>
                                    <strong>{{ $reservation->tables->pluck('title')->implode(', ') }}</strong>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Thông tin nhà hàng --}}
            @if($reservation->restaurant)
            <div class="card border-0 shadow-sm mb-4" style="border-radius: var(--border-radius);">
                <div class="card-header bg-success text-white" style="border-radius: var(--border-radius) var(--border-radius) 0 0;">
                    <h5 class="mb-0">
                        <i class="fas fa-utensils me-2"></i>Thông tin nhà hàng
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex align-items-start">
                        @if($reservation->restaurant->image)
                        <img src="{{ asset('uploads/restaurants/' . $reservation->restaurant->image) }}" 
                             alt="{{ $reservation->restaurant->title }}"
                             class="rounded me-3"
                             style="width: 100px; height: 100px; object-fit: cover;">
                        @endif
                        <div class="flex-grow-1">
                            <h5 class="mb-2">
                                <a href="{{ route('chi-tiet-restaurant', $reservation->restaurant->slug) }}" class="text-decoration-none text-dark">
                                    {{ $reservation->restaurant->title }}
                                </a>
                            </h5>
                            @if($reservation->restaurant->address)
                            <p class="text-muted mb-2">
                                <i class="fas fa-map-marker-alt me-1 text-primary"></i>
                                {{ $reservation->restaurant->address }}
                            </p>
                            @endif
                            @if($reservation->restaurant->phone)
                            <p class="text-muted mb-2">
                                <i class="fas fa-phone me-1 text-primary"></i>
                                <a href="tel:{{ $reservation->restaurant->phone }}" class="text-decoration-none">{{ $reservation->restaurant->phone }}</a>
                            </p>
                            @endif
                            @if($reservation->restaurant->open_time && $reservation->restaurant->close_time)
                            <p class="text-muted mb-0">
                                <i class="fas fa-clock me-1 text-primary"></i>
                                {{ $reservation->restaurant->open_time }} - {{ $reservation->restaurant->close_time }}
                            </p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endif

            {{-- Món ăn đã đặt --}}
            @if($reservation->items && $reservation->items->count() > 0)
            <div class="card border-0 shadow-sm mb-4" style="border-radius: var(--border-radius);">
                <div class="card-header bg-info text-white" style="border-radius: var(--border-radius) var(--border-radius) 0 0;">
                    <h5 class="mb-0">
                        <i class="fas fa-utensils me-2"></i>Món ăn đã đặt
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Tên món</th>
                                    <th class="text-center">Số lượng</th>
                                    <th class="text-end">Đơn giá</th>
                                    <th class="text-end pe-4">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reservation->items as $item)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            @if($item->menu->image)
                                            <img src="{{ asset('uploads/menus/' . $item->menu->image) }}" 
                                                 alt="{{ $item->menu->name }}"
                                                 class="rounded me-3"
                                                 style="width: 50px; height: 50px; object-fit: cover;">
                                            @endif
                                            <div>
                                                <strong>{{ $item->menu->name }}</strong>
                                                @if($item->menu->foodCategory)
                                                <br><small class="text-muted">
                                                    <i class="fas fa-tag me-1"></i>{{ $item->menu->foodCategory->name }}
                                                </small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-primary">{{ $item->quantity }}</span>
                                    </td>
                                    <td class="text-end">
                                        {{ number_format($item->menu->price, 0, ',', '.') }}₫
                                    </td>
                                    <td class="text-end pe-4 fw-bold">
                                        {{ number_format($item->menu->price * $item->quantity, 0, ',', '.') }}₫
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif
        </div>

        {{-- Sidebar --}}
        <div class="col-lg-4">
            {{-- Trạng thái đơn hàng --}}
            <div class="card border-0 shadow-sm mb-4" style="border-radius: var(--border-radius);">
                <div class="card-header bg-primary text-white" style="border-radius: var(--border-radius) var(--border-radius) 0 0;">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>Trạng thái đơn hàng
                    </h5>
                </div>
                <div class="card-body p-4 text-center">
                    @php
                        $statusColors = [
                            'Chờ xác nhận' => ['bg' => 'warning', 'icon' => 'fa-clock', 'text' => 'Đang chờ nhà hàng xác nhận'],
                            'Đã xác nhận' => ['bg' => 'info', 'icon' => 'fa-check-circle', 'text' => 'Nhà hàng đã xác nhận đơn hàng'],
                            'Hoàn thành' => ['bg' => 'success', 'icon' => 'fa-check-double', 'text' => 'Đơn hàng đã hoàn thành'],
                        ];
                        $status = $reservation->status ?? 'Chờ xác nhận';
                        $color = $statusColors[$status] ?? $statusColors['Chờ xác nhận'];
                    @endphp
                    <span class="badge bg-{{ $color['bg'] }} mb-3" style="font-size: 1rem; padding: 0.6rem 1.2rem;">
                        <i class="fas {{ $color['icon'] }} me-2"></i>{{ $status }}
                    </span>
                    <p class="text-muted mb-0 small">{{ $color['text'] }}</p>
                </div>
            </div>

            {{-- Tổng tiền --}}
            <div class="card border-0 shadow-sm mb-4" style="border-radius: var(--border-radius);">
                <div class="card-header bg-success text-white" style="border-radius: var(--border-radius) var(--border-radius) 0 0;">
                    <h5 class="mb-0">
                        <i class="fas fa-receipt me-2"></i>Tổng tiền
                    </h5>
                </div>
                <div class="card-body p-4 text-center">
                    <h2 class="text-success mb-0 fw-bold">
                        {{ number_format($reservation->total_price, 0, ',', '.') }}₫
                    </h2>
                    <small class="text-muted">Tổng giá trị đơn hàng</small>
                </div>
            </div>

            {{-- Thông tin khách hàng --}}
            <div class="card border-0 shadow-sm mb-4" style="border-radius: var(--border-radius);">
                <div class="card-header bg-secondary text-white" style="border-radius: var(--border-radius) var(--border-radius) 0 0;">
                    <h5 class="mb-0">
                        <i class="fas fa-user me-2"></i>Thông tin liên hệ
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <small class="text-muted d-block">Họ tên</small>
                        <strong>{{ $reservation->fullname }}</strong>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Email</small>
                        <strong>{{ $reservation->email }}</strong>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Số điện thoại</small>
                        <strong>{{ $reservation->phone }}</strong>
                    </div>
                    @if($reservation->note)
                    <div>
                        <small class="text-muted d-block">Ghi chú</small>
                        <p class="mb-0">{{ $reservation->note }}</p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Thao tác --}}
            <div class="d-grid gap-2">
                <a href="{{ route('my-reservations') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Quay lại danh sách
                </a>
                @if($reservation->restaurant)
                <a href="{{ route('chi-tiet-restaurant', $reservation->restaurant->slug) }}" class="btn btn-primary">
                    <i class="fas fa-utensils me-2"></i>Xem nhà hàng
                </a>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection

