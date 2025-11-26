@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title mb-0">
            <i class="fas fa-edit me-2"></i>Cập nhật Đặt Bàn
        </h3>
    </div>
    <div class="card-body">
        <form action="{{ route('reservations.update', $reservation->id) }}" method="POST">
        @csrf
        @method('PUT')

            <!-- Thông tin khách hàng -->
            <div class="mb-3">
                <label class="form-label">Họ tên</label>
            <input type="text" name="fullname" class="form-control"
                   value="{{ old('fullname', $reservation->fullname) }}" required>
        </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control"
                   value="{{ old('email', $reservation->email) }}" required>
        </div>

            <div class="mb-3">
                <label class="form-label">Điện thoại</label>
            <input type="text" name="phone" class="form-control"
                   value="{{ old('phone', $reservation->phone) }}" required>
        </div>

            <div class="mb-3">
                <label class="form-label">Số lượng khách</label>
            <input type="number" name="guest_count" class="form-control"
                   value="{{ old('guest_count', $reservation->guest_count) }}" min="1" required>
        </div>

            <div class="mb-3">
                <label class="form-label">Ghi chú</label>
            <textarea name="note" class="form-control">{{ old('note', $reservation->note) }}</textarea>
        </div>

            <!-- Chọn bàn -->
            <div class="mb-3">
                <label class="form-label">Chọn bàn</label>
            <select name="table_ids[]" class="form-control" multiple required>
                @foreach($tables as $table)
                    <option value="{{ $table->id }}"
                        {{ in_array($table->id, $reservation->tables->pluck('id')->toArray()) ? 'selected' : '' }}>
                        {{ $table->title }}
                    </option>
                @endforeach
            </select>
            <small class="text-muted">Giữ Ctrl (hoặc Cmd trên Mac) để chọn nhiều bàn</small>
        </div>

            <!-- Chọn món ăn -->
            <div class="mb-3">
                <label class="form-label">Chọn món ăn</label>
            @foreach($menus as $menu)
                <div class="mb-2">
                    <label>{{ $menu->name }} ({{ number_format($menu->price, 0, ',', '.') }}đ)</label>
                    <input type="number" name="menus[{{ $menu->id }}]" class="form-control"
                        value="{{ old('menus.' . $menu->id, $reservation->items->firstWhere('menu_id', $menu->id)?->quantity ?? 0) }}"
                        min="0">
                </div>
            @endforeach
        </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('reservations.show', $reservation->id) }}" class="btn btn-secondary">Huỷ</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i>Cập nhật
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
