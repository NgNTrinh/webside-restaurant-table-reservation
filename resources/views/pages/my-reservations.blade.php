@extends('layout')

@section('content')

{{-- Banner --}}
<div class="compact-banner">
    <div class="container">
        <h1>Đơn đặt bàn của tôi</h1>
        <p class="mb-0" style="opacity: 0.9;">Xem lịch sử và chi tiết các đơn đặt bàn của bạn</p>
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

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($reservations->count() > 0)
        <div class="row g-4">
            @foreach ($reservations as $reservation)
                <div class="col-12">
                    <div class="card border-0 shadow-sm" style="border-radius: var(--border-radius);">
                        <div class="card-body p-4">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <div class="d-flex align-items-start mb-3">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                                <i class="fas fa-utensils fa-lg"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h5 class="mb-2 fw-bold">
                                                <a href="{{ route('chi-tiet-restaurant', $reservation->restaurant->slug) }}" class="text-decoration-none text-dark">
                                                    {{ $reservation->restaurant->title ?? 'Không xác định' }}
                                                </a>
                                            </h5>
                                            <div class="d-flex flex-wrap gap-3 mb-2">
                                                <span class="text-muted">
                                                    <i class="fas fa-calendar-alt me-1 text-primary"></i>
                                                    {{ \Carbon\Carbon::parse($reservation->reservation_date)->format('d/m/Y') }}
                                                </span>
                                                <span class="text-muted">
                                                    <i class="fas fa-clock me-1 text-primary"></i>
                                                    {{ substr($reservation->reservation_time, 0, 5) }}
                                                </span>
                                                <span class="text-muted">
                                                    <i class="fas fa-users me-1 text-primary"></i>
                                                    {{ $reservation->guest_count }} khách
                                                </span>
                                            </div>
                                            @if($reservation->tables && $reservation->tables->count() > 0)
                                                <div class="mb-2">
                                                    <span class="badge bg-info">
                                                        <i class="fas fa-chair me-1"></i>
                                                        Bàn: {{ $reservation->tables->pluck('title')->implode(', ') }}
                                                    </span>
                                                </div>
                                            @endif
                                            @if($reservation->items && $reservation->items->count() > 0)
                                                <div class="text-muted small">
                                                    <i class="fas fa-utensils me-1"></i>
                                                    {{ $reservation->items->count() }} món đã đặt
                                                </div>
                                            @endif
                                            <div class="mt-2">
                                                @php
                                                    $statusColors = [
                                                        'Chờ xác nhận' => ['bg' => 'warning', 'icon' => 'fa-clock'],
                                                        'Đã xác nhận' => ['bg' => 'info', 'icon' => 'fa-check-circle'],
                                                        'Hoàn thành' => ['bg' => 'success', 'icon' => 'fa-check-double'],
                                                    ];
                                                    $status = $reservation->status ?? 'Chờ xác nhận';
                                                    $color = $statusColors[$status] ?? $statusColors['Chờ xác nhận'];
                                                @endphp
                                                <span class="badge bg-{{ $color['bg'] }}">
                                                    <i class="fas {{ $color['icon'] }} me-1"></i>{{ $status }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 text-md-end">
                                    <div class="mb-3">
                                        <h4 class="text-primary mb-0 fw-bold">
                                            {{ number_format($reservation->total_price, 0, ',', '.') }}₫
                                        </h4>
                                        <small class="text-muted">Tổng tiền</small>
                                    </div>
                                    <div class="d-flex gap-2 justify-content-md-end">
                                        <a href="{{ route('my-reservations.show', $reservation->id) }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-eye me-1"></i>Chi tiết
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Phân trang --}}
        <div class="mt-4">
            {{ $reservations->links() }}
        </div>
    @else
        <div class="text-center py-5">
            <div class="mb-4">
                <i class="fas fa-clipboard-list" style="font-size: 5rem; color: var(--text-muted); opacity: 0.3;"></i>
            </div>
            <h3 class="mb-3" style="color: var(--text-muted);">Chưa có đơn đặt bàn nào</h3>
            <p class="text-muted mb-4">Bạn chưa có đơn đặt bàn nào. Hãy khám phá các nhà hàng và đặt bàn ngay!</p>
            <a href="{{ route('trang_chu') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-utensils me-2"></i>Khám phá nhà hàng
            </a>
        </div>
    @endif
</div>

@endsection

