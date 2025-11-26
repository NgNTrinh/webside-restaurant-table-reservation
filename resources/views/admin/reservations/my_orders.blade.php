@extends('layouts.app')

@section('content')
<div class="card" style="border: none; box-shadow: var(--shadow-md);">
    <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 12px 12px 0 0;">
        <h3 class="card-title mb-0 text-white">
            <i class="fas fa-clipboard-list me-2"></i>Đơn hàng của tôi
        </h3>
    </div>
    <div class="card-body" style="padding: 1.5rem;">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 8px;">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($reservations->count())
            <div class="table-responsive" style="border-radius: 8px; overflow: hidden;">
                <table class="table table-hover align-middle mb-0" style="margin-bottom: 0;">
                    <thead style="background: var(--light-bg);">
                        <tr>
                            <th style="padding: 1rem; font-weight: 600; color: var(--text-primary);">#</th>
                            <th style="padding: 1rem; font-weight: 600; color: var(--text-primary);">Nhà hàng</th>
                            <th style="padding: 1rem; font-weight: 600; color: var(--text-primary);">Bàn đã đặt</th>
                            <th style="padding: 1rem; font-weight: 600; color: var(--text-primary);">Số khách</th>
                            <th style="padding: 1rem; font-weight: 600; color: var(--text-primary);">Tổng tiền</th>
                            <th style="padding: 1rem; font-weight: 600; color: var(--text-primary);">Ngày đặt</th>
                            <th style="padding: 1rem; font-weight: 600; color: var(--text-primary);">Trạng thái</th>
                            <th style="padding: 1rem; font-weight: 600; color: var(--text-primary); text-align: center;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reservations as $reservation)
                            <tr data-bs-toggle="collapse" data-bs-target="#items-{{ $reservation->id }}" 
                                style="cursor: pointer; border-bottom: 1px solid var(--border-color); transition: all 0.2s;"
                                class="reservation-row">
                                <td style="padding: 1rem;">
                                    <span class="badge" style="background: var(--primary-color); color: white; padding: 0.4rem 0.8rem; border-radius: 6px; font-weight: 500;">
                                        #{{ $reservation->id }}
                                    </span>
                                </td>
                                <td style="padding: 1rem;">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-store me-2 text-primary"></i>
                                        <span style="font-weight: 500;">{{ $reservation->restaurant ? $reservation->restaurant->title : 'Không xác định' }}</span>
                                    </div>
                                </td>
                                <td style="padding: 1rem;">
                                    @if($reservation->tables && $reservation->tables->count())
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach($reservation->tables as $table)
                                                <span class="badge" style="background: #e0e7ff; color: #6366f1; padding: 0.3rem 0.6rem; border-radius: 6px;">
                                                    <i class="fas fa-chair me-1"></i>{{ $table->title }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-muted">Không xác định</span>
                                    @endif
                                </td>
                                <td style="padding: 1rem;">
                                    <span class="badge" style="background: #fef3c7; color: #92400e; padding: 0.4rem 0.8rem; border-radius: 6px;">
                                        <i class="fas fa-users me-1"></i>{{ $reservation->guest_count }}
                                    </span>
                                </td>
                                <td style="padding: 1rem;">
                                    <span style="font-weight: 600; color: var(--success); font-size: 1rem;">
                                        {{ number_format($reservation->total_price, 0, ',', '.') }}₫
                                    </span>
                                </td>
                                <td style="padding: 1rem;">
                                    <div style="font-size: 0.85rem; color: var(--text-secondary);">
                                        <div><i class="fas fa-calendar me-1"></i>{{ \Carbon\Carbon::parse($reservation->reservation_date)->format('d/m/Y') }}</div>
                                        <div><i class="fas fa-clock me-1"></i>{{ substr($reservation->reservation_time, 0, 5) }}</div>
                                    </div>
                                </td>
                                <td style="padding: 1rem;">
                                    @php
                                        $statusColors = [
                                            'Chờ xác nhận' => ['bg' => '#fef3c7', 'text' => '#92400e', 'icon' => 'fa-clock'],
                                            'Đã xác nhận' => ['bg' => '#dbeafe', 'text' => '#1e40af', 'icon' => 'fa-check-circle'],
                                            'Hoàn thành' => ['bg' => '#d1fae5', 'text' => '#065f46', 'icon' => 'fa-check-double'],
                                        ];
                                        $status = $reservation->status ?? 'Chờ xác nhận';
                                        $color = $statusColors[$status] ?? $statusColors['Chờ xác nhận'];
                                    @endphp
                                    <span class="badge" style="background: {{ $color['bg'] }}; color: {{ $color['text'] }}; padding: 0.4rem 0.8rem; border-radius: 6px; font-weight: 500;">
                                        <i class="fas {{ $color['icon'] }} me-1"></i>{{ $status }}
                                    </span>
                                </td>
                                <td style="padding: 1rem; text-align: center;">
                                    <a href="{{ route('reservations.show', $reservation->id) }}" 
                                       class="btn btn-sm btn-info rounded" 
                                       style="padding: 0.4rem 0.8rem; border: none; box-shadow: var(--shadow-sm);"
                                       onclick="event.stopPropagation();">
                                        <i class="fas fa-eye me-1"></i>Chi tiết
                                    </a>
                                </td>
                            </tr>
                            <tr class="collapse" id="items-{{ $reservation->id }}" style="background: var(--light-bg);">
                                <td colspan="8" style="padding: 1.5rem;">
                                    <div class="d-flex align-items-center mb-3">
                                        <i class="fas fa-utensils me-2 text-primary"></i>
                                        <strong style="font-size: 1.1rem; color: var(--text-primary);">Món ăn đã đặt:</strong>
                                    </div>
                                    @if($reservation->items && $reservation->items->count())
                                        <div class="row g-3">
                                            @foreach($reservation->items as $item)
                                                <div class="col-md-6">
                                                    <div class="card" style="border: 1px solid var(--border-color); border-radius: 8px; padding: 1rem;">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <div>
                                                                <div style="font-weight: 500; color: var(--text-primary); margin-bottom: 0.3rem;">
                                                                    {{ $item->menu->name }}
                                                                </div>
                                                                <div style="font-size: 0.85rem; color: var(--text-secondary);">
                                                                    <span class="badge" style="background: #dbeafe; color: #1e40af; padding: 0.2rem 0.5rem; border-radius: 4px;">
                                                                        Số lượng: {{ $item->quantity }}
                                                                    </span>
                                                                </div>
                                                            </div>
                                                            <div style="text-align: right;">
                                                                <div style="font-size: 0.85rem; color: var(--text-secondary);">
                                                                    {{ number_format($item->menu->price, 0, ',', '.') }}₫
                                                                </div>
                                                                <div style="font-weight: 600; color: var(--success);">
                                                                    {{ number_format($item->menu->price * $item->quantity, 0, ',', '.') }}₫
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="mt-3 pt-3" style="border-top: 2px solid var(--border-color);">
                                            <div class="d-flex justify-content-end align-items-center">
                                                <span style="font-size: 1.1rem; color: var(--text-secondary); margin-right: 1rem;">Tổng tiền:</span>
                                                <span style="font-weight: 700; font-size: 1.3rem; color: var(--success);">
                                                    {{ number_format($reservation->total_price, 0, ',', '.') }}₫
                                                </span>
                                            </div>
                                        </div>
                                    @else
                                        <div style="text-align: center; padding: 1rem; color: var(--text-secondary);">
                                            <i class="fas fa-utensils me-2"></i>Không có món ăn nào được đặt
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($reservations->hasPages())
                <div class="mt-4 d-flex justify-content-center">
                    {{ $reservations->links() }}
                </div>
            @endif
        @else
            <div style="text-align: center; padding: 4rem; color: var(--text-secondary);">
                <i class="fas fa-inbox fa-4x mb-3" style="opacity: 0.3;"></i>
                <div style="font-size: 1.2rem; margin-bottom: 0.5rem;">Bạn chưa có đơn hàng nào</div>
                <div style="font-size: 0.9rem;">Các đơn đặt bàn của bạn sẽ hiển thị tại đây</div>
            </div>
        @endif
    </div>
</div>

<style>
    .reservation-row:hover {
        background-color: #f8fafc;
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    .reservation-row[aria-expanded="true"] {
        background-color: #f1f5f9;
    }
</style>
@endsection
