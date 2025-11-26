@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">
            <i class="fas fa-utensils me-2"></i>Danh sách món ăn: <strong>{{ $restaurant->title }}</strong>
        </h3>
        <div>
            <a href="{{ restaurant_list_route() }}" class="btn btn-secondary btn-sm me-2">
                <i class="fas fa-arrow-left me-1"></i>Quay lại
            </a>
            <a href="{{ route('menu.create', $restaurant->id) }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i>Thêm món
            </a>
        </div>
    </div>
    <div class="card-body">
        @if($menus->isEmpty())
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>Không có món nào trong nhà hàng này.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                    <tr>
                        <th>Tên món</th>
                        <th>Danh mục</th>
                        <th>Nhà hàng</th>
                        <th>Giá</th>
                        <th>Hình ảnh</th>
                        <th>Mô tả</th>
                        <th>Trạng thái</th>
                        <th>Quản lý</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($menus as $menu)
                        <tr>
                            <td>{{ $menu->name }}</td>
                            <td>{{ optional($menu->foodCategory)->name ?? 'Chưa phân loại' }}</td>
                            <td>{{ optional($menu->restaurant)->title ?? 'Không xác định' }}</td>
                            <td>{{ number_format($menu->price, 0, ',', '.') }} VNĐ</td>
                            <td>
                                @if($menu->image)
                                    <img src="{{ asset('uploads/menus/' . $menu->image) }}" width="40" height="40" style="object-fit: cover;" class="rounded">
                                @else
                                    <em>Không có ảnh</em>
                                @endif
                            </td>
                            <td>{{ $menu->description }}</td>
                            <td>
                                <span class="badge {{ $menu->status == 'available' ? 'badge-success' : 'badge-secondary' }}">
                                    {{ $menu->status == 'available' ? 'Hiện' : 'Ẩn' }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <!-- Nút sửa -->
                                    <a href="{{ route('menu.edit', [$menu->id]) }}" class="btn btn-sm btn-warning rounded" title="Sửa">Sửa</a>
                                    
                                    <!-- Nút xóa -->
                                    <form action="{{ route('menu.destroy', [$menu->id]) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa món ăn này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger rounded" type="submit" title="Xóa">Xóa</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
        @endif
    </div>
</div>
@endsection
