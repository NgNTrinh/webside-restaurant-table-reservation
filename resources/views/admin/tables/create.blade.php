@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">
            <i class="fas fa-plus-circle me-2"></i>Thêm bàn mới: <strong>{{ $restaurant->title }}</strong>
        </h3>
        <a href="{{ restaurant_list_route() }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i>Quay lại
        </a>
    </div>
    <div class="card-body">

        {{-- Hiển thị thông báo thành công --}}
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            </div>
        @endif

        {{-- Hiển thị lỗi --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form thêm bàn --}}
        <div class="card mb-4" style="background: var(--light-bg);">
            <div class="card-body">
            <form action="{{ route('table.store', $restaurant->id) }}" method="POST">
                @csrf

                <div class="form-group mb-3">
                    <label class="form-label"><strong>Tên bàn</strong></label>
                    <input type="text" name="title" class="form-control" placeholder="VD: Bàn số 1" required>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label"><strong>Loại bàn</strong></label>
                    <select name="type" class="form-control" required>
                        <option value="indoor">Trong nhà</option>
                        <option value="outdoor">Ngoài trời</option>
                        <option value="VIP">VIP</option>
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label"><strong>Số chỗ ngồi</strong></label>
                    <input type="number" name="seats" class="form-control" placeholder="VD: 4" required>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label"><strong>Trạng thái</strong></label>
                    <select name="status" class="form-control" required>
                        <option value="available">Còn chỗ</option>
                        <option value="occupied">Đã có người</option>
                        <option value="reserved">Đã đặt trước</option>
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label"><strong>Ghi chú</strong></label>
                    <textarea name="note" class="form-control" rows="2" placeholder="VD: Gần cửa sổ..."></textarea>
                </div>

                                <button type="submit" class="btn btn-primary rounded">
                    <i class="fas fa-plus me-1"></i>Thêm bàn
                </button>
            </form>
        </div>
    </div>

        {{-- Danh sách các bàn --}}
        <h4 class="mt-4 mb-3">
            <i class="fas fa-list me-2"></i>Danh sách các bàn của nhà hàng
        </h4>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                <tr>
                    <th>Tên bàn</th>
                    <th>Loại</th>
                    <th>Số chỗ</th>
                    <th>Trạng thái</th>
                    <th>Ghi chú</th>
                    <th class="text-center">Quản lý</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tables as $table)
                    <tr>
                        <td>{{ $table->title }}</td>
                        <td>{{ ucfirst($table->type) }}</td>
                        <td>{{ $table->seats }}</td>
                        <td>
                            @if($table->status == 'available')
                                <span class="badge bg-success">Còn chỗ</span>
                            @elseif($table->status == 'occupied')
                                <span class="badge bg-danger">Đã có người</span>
                            @else
                                <span class="badge bg-warning text-dark">Đã đặt trước</span>
                            @endif
                        </td>
                        <td>{{ $table->note }}</td>
                        <td class="text-center">
                            <form action="{{ route('table.destroy', $table->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa bàn này?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger rounded">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center">⚠️ Chưa có bàn nào</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
</div>
@endsection
