@extends('layouts.app')

@section('content')
<div class="card" style="border: none; box-shadow: var(--shadow-md);">
    <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 12px 12px 0 0;">
        <h3 class="card-title mb-0 text-white">
            <i class="fas fa-info-circle me-2"></i>Chi tiết Đặt Bàn #{{ $reservation->id }}
        </h3>
    </div>
    <div class="card-body" style="padding: 2rem;">
        
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 8px;">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Trạng thái đơn hàng -->
        <div class="card mb-4" style="border: 1px solid var(--border-color); box-shadow: var(--shadow-sm); border-radius: 12px;">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 12px 12px 0 0;">
                <h5 class="mb-0 text-white">
                    <i class="fas fa-info-circle me-2"></i>Trạng thái đơn hàng
                </h5>
            </div>
            <div class="card-body" style="padding: 1.5rem;">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        @php
                            $statusColors = [
                                'Chờ xác nhận' => ['bg' => '#fef3c7', 'text' => '#92400e', 'icon' => 'fa-clock'],
                                'Đã xác nhận' => ['bg' => '#dbeafe', 'text' => '#1e40af', 'icon' => 'fa-check-circle'],
                                'Hoàn thành' => ['bg' => '#d1fae5', 'text' => '#065f46', 'icon' => 'fa-check-double'],
                            ];
                            $currentStatus = $reservation->status ?? 'Chờ xác nhận';
                            $color = $statusColors[$currentStatus] ?? $statusColors['Chờ xác nhận'];
                        @endphp
                        <div>
                            <div style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.5rem;">
                                Trạng thái hiện tại:
                            </div>
                            <span class="badge" style="background: {{ $color['bg'] }}; color: {{ $color['text'] }}; padding: 0.6rem 1.2rem; border-radius: 8px; font-weight: 600; font-size: 1rem;">
                                <i class="fas {{ $color['icon'] }} me-2"></i>{{ $currentStatus }}
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        @if (auth()->user()->role === 'admin' || 
                             (auth()->user()->role === 'restaurant' && $reservation->restaurant && $reservation->restaurant->user_id === auth()->id()))
                            <form action="{{ route('reservations.updateStatus', $reservation->id) }}" method="POST" class="d-flex align-items-end gap-2">
                                @csrf
                                @method('PATCH')
                                <div class="flex-grow-1">
                                    <label for="status" style="font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 0.3rem; display: block;">
                                        Cập nhật trạng thái:
                                    </label>
                                    <select name="status" id="status" class="form-select" style="border-radius: 8px; border: 1px solid var(--border-color); padding: 0.6rem;">
                                        <option value="Chờ xác nhận" {{ $currentStatus === 'Chờ xác nhận' ? 'selected' : '' }}>Chờ xác nhận</option>
                                        <option value="Đã xác nhận" {{ $currentStatus === 'Đã xác nhận' ? 'selected' : '' }}>Đã xác nhận</option>
                                        <option value="Hoàn thành" {{ $currentStatus === 'Hoàn thành' ? 'selected' : '' }}>Hoàn thành</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary" style="padding: 0.6rem 1.5rem; border-radius: 8px; border: none; box-shadow: var(--shadow-sm);">
                                    <i class="fas fa-save me-1"></i>Cập nhật
                                </button>
                            </form>
                        @else
                            <div style="color: var(--text-secondary); font-size: 0.9rem;">
                                <i class="fas fa-info-circle me-1"></i>Chỉ nhà hàng và quản trị viên mới có thể cập nhật trạng thái
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Thông tin đặt bàn -->
            <div class="col-md-6">
                <div class="card h-100" style="border: 1px solid var(--border-color); box-shadow: var(--shadow-sm); border-radius: 12px;">
                    <div class="card-header" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border: none; border-radius: 12px 12px 0 0;">
                        <h5 class="mb-0 text-white">
                            <i class="fas fa-calendar-alt me-2"></i>Thông tin đặt bàn
                        </h5>
                    </div>
                    <div class="card-body" style="padding: 1.5rem;">
                        <div class="mb-3">
                            <div style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.3rem;">
                                <i class="fas fa-calendar me-2 text-primary"></i>Ngày đặt
                            </div>
                            <div style="font-weight: 600; font-size: 1.1rem; color: var(--text-primary);">
                                {{ \Carbon\Carbon::parse($reservation->reservation_date)->format('d/m/Y') }}
                            </div>
                        </div>
                        <div class="mb-3">
                            <div style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.3rem;">
                                <i class="fas fa-clock me-2 text-primary"></i>Giờ đặt
                            </div>
                            <div style="font-weight: 600; font-size: 1.1rem; color: var(--text-primary);">
                                {{ substr($reservation->reservation_time, 0, 5) }}
                            </div>
                        </div>
                        <div class="mb-3">
                            <div style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.3rem;">
                                <i class="fas fa-users me-2 text-primary"></i>Số khách
                            </div>
                            <div style="font-weight: 600; font-size: 1.1rem; color: var(--text-primary);">
                                {{ $reservation->guest_count }} người
                            </div>
                        </div>
                        <div class="mb-3">
                            <div style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.3rem;">
                                <i class="fas fa-store me-2 text-primary"></i>Nhà hàng
                            </div>
                            <div style="font-weight: 600; font-size: 1.1rem;">
                                @if($reservation->restaurant)
                                    <a href="{{ route('chi-tiet-restaurant', $reservation->restaurant->slug) }}" 
                                       class="text-decoration-none text-primary">
                                        {{ $reservation->restaurant->title }}
                                    </a>
                                @else
                                    <span class="text-muted">Không xác định</span>
                                @endif
                            </div>
                        </div>
                        <div>
                            <div style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.5rem;">
                                <i class="fas fa-chair me-2 text-primary"></i>Các bàn đã đặt
                            </div>
                            <div>
                                @if($reservation->tables && $reservation->tables->count())
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach($reservation->tables as $table)
                                            <span class="badge" style="background: #e0e7ff; color: #6366f1; padding: 0.5rem 1rem; border-radius: 8px; font-size: 0.9rem; font-weight: 500;">
                                                <i class="fas fa-chair me-1"></i>{{ $table->title }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-muted">Không xác định</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Thông tin khách hàng -->
            <div class="col-md-6">
                <div class="card h-100" style="border: 1px solid var(--border-color); box-shadow: var(--shadow-sm); border-radius: 12px;">
                    <div class="card-header" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border: none; border-radius: 12px 12px 0 0;">
                        <h5 class="mb-0 text-white">
                            <i class="fas fa-user me-2"></i>Thông tin khách hàng
                        </h5>
                    </div>
                    <div class="card-body" style="padding: 1.5rem;">
                        <div class="mb-3">
                            <div style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.3rem;">
                                <i class="fas fa-user me-2 text-primary"></i>Họ tên
                            </div>
                            <div style="font-weight: 600; font-size: 1.1rem; color: var(--text-primary);">
                                {{ $reservation->fullname }}
                            </div>
                        </div>
                        <div class="mb-3">
                            <div style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.3rem;">
                                <i class="fas fa-envelope me-2 text-primary"></i>Email
                            </div>
                            <div style="font-weight: 500; color: var(--text-primary);">
                                {{ $reservation->email }}
                            </div>
                        </div>
                        <div class="mb-3">
                            <div style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.3rem;">
                                <i class="fas fa-phone me-2 text-primary"></i>Số điện thoại
                            </div>
                            <div style="font-weight: 500; color: var(--text-primary);">
                                {{ $reservation->phone }}
                            </div>
                        </div>
                        <div>
                            <div style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.3rem;">
                                <i class="fas fa-sticky-note me-2 text-primary"></i>Ghi chú
                            </div>
                            <div style="color: var(--text-primary); padding: 0.75rem; background: var(--light-bg); border-radius: 8px; min-height: 60px;">
                                {{ $reservation->note ?? 'Không có ghi chú' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Món ăn đã đặt -->
        <div class="card mt-4" style="border: 1px solid var(--border-color); box-shadow: var(--shadow-sm); border-radius: 12px;">
            <div class="card-header" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); border: none; border-radius: 12px 12px 0 0;">
                <h5 class="mb-0 text-white">
                    <i class="fas fa-utensils me-2"></i>Món ăn đã đặt
                </h5>
            </div>
            <div class="card-body" style="padding: 1.5rem;">
                @if($reservation->items->count())
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead style="background: var(--light-bg);">
                                <tr>
                                    <th style="padding: 1rem; font-weight: 600; color: var(--text-primary);">STT</th>
                                    <th style="padding: 1rem; font-weight: 600; color: var(--text-primary);">Tên món</th>
                                    <th style="padding: 1rem; font-weight: 600; color: var(--text-primary); text-align: center;">Số lượng</th>
                                    <th style="padding: 1rem; font-weight: 600; color: var(--text-primary); text-align: right;">Đơn giá</th>
                                    <th style="padding: 1rem; font-weight: 600; color: var(--text-primary); text-align: right;">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reservation->items as $index => $item)
                                    <tr style="border-bottom: 1px solid var(--border-color);">
                                        <td style="padding: 1rem;">{{ $index + 1 }}</td>
                                        <td style="padding: 1rem;">
                                            <div style="font-weight: 500; color: var(--text-primary);">
                                                {{ $item->menu->name }}
                                            </div>
                                        </td>
                                        <td style="padding: 1rem; text-align: center;">
                                            <span class="badge" style="background: #dbeafe; color: #1e40af; padding: 0.4rem 0.8rem; border-radius: 6px; font-weight: 500;">
                                                {{ $item->quantity }}
                                            </span>
                                        </td>
                                        <td style="padding: 1rem; text-align: right; color: var(--text-secondary);">
                                            {{ number_format($item->menu->price, 0, ',', '.') }}₫
                                        </td>
                                        <td style="padding: 1rem; text-align: right; font-weight: 600; color: var(--text-primary);">
                                            {{ number_format($item->menu->price * $item->quantity, 0, ',', '.') }}₫
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr style="background: var(--light-bg);">
                                    <td colspan="4" style="padding: 1rem; text-align: right; font-weight: 600; font-size: 1.1rem;">
                                        Tổng tiền:
                                    </td>
                                    <td style="padding: 1rem; text-align: right; font-weight: 700; font-size: 1.3rem; color: var(--success);">
                                        {{ number_format($reservation->total_price, 0, ',', '.') }}₫
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @else
                    <div style="text-align: center; padding: 3rem; color: var(--text-secondary);">
                        <i class="fas fa-utensils fa-3x mb-3" style="opacity: 0.3;"></i>
                        <div style="font-size: 1.1rem;">Không có món ăn nào được đặt</div>
                    </div>
                @endif
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-4">
            <a href="{{ url()->previous() }}" class="btn btn-secondary rounded" style="padding: 0.6rem 1.5rem; box-shadow: var(--shadow-sm);">
                <i class="fas fa-arrow-left me-2"></i>Quay lại
            </a>
            @if (auth()->user()->role === 'admin' || 
                 (auth()->user()->role === 'restaurant' && $reservation->restaurant && $reservation->restaurant->user_id === auth()->id()))
                <div class="d-flex gap-2">
                    <a href="{{ route('reservations.edit', $reservation->id) }}" class="btn btn-warning rounded" style="padding: 0.6rem 1.5rem; box-shadow: var(--shadow-sm);">
                        <i class="fas fa-edit me-2"></i>Sửa đơn hàng
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
