@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">
            <i class="fas fa-folder-open me-2"></i>Danh sách danh mục
        </h3>
        <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i>Thêm danh mục
        </a>
    </div>

    {{-- Hiển thị lỗi nếu có --}}
    @if ($errors->any())
        <div class="alert alert-danger mt-2">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Tiêu đề</th>
                    <th>Hình</th>
                    <th>Mô tả</th>
                    <th>Slug</th>
                    <th>Ngày tạo</th>
                    <th>Ngày cập nhật</th>
                    <th>Trạng thái</th>
                    <th>Quản lý</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $key => $cate)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $cate->title }}</td>
                        <td>
                            <img src="{{ asset('uploads/categories/' . $cate->image) }}" height="40" width="40" class="rounded" alt="Hình">
                        </td>
                        <td>{{ $cate->description }}</td>
                        <td>{{ $cate->slug }}</td>
                        <td>{{ $cate->created_at }}</td>
                        <td>{{ $cate->updated_at }}</td>
                        <td>
                            @if ($cate->status == 1)
                                <span class="badge bg-success">Hiển thị</span>
                            @else
                                <span class="badge bg-secondary">Ẩn</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('categories.edit', $cate->id) }}" class="btn btn-sm btn-warning mb-1 rounded">Sửa</a>

                            <form action="{{ route('categories.destroy', $cate->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có muốn xóa không?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger rounded">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @endforeach

                @if (empty($categories))

                    <tr>
                        <td colspan="9" class="text-center">Không có danh mục nào</td>
                    </tr>
                @endif
            </tbody>
        </table>
        </div>
    </div>
</div>
@endsection
