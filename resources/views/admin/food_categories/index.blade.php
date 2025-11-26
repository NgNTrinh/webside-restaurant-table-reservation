@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">
            <i class="fas fa-tags me-2"></i>Danh sách danh mục món ăn
        </h3>
        <a href="{{ route('food-categories.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i>Thêm danh mục
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success mt-2">
            {{ session('success') }}
        </div>
    @endif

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
                    <th>Tên danh mục</th>
                    <th>Mô tả</th>
                    <th>Slug</th>
                    <th>Ngày tạo</th>
                    <th>Quản lý</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($foodCategories as $key => $category)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->description ?? 'Không có mô tả' }}</td>
                        <td>{{ $category->slug }}</td>
                        <td>{{ $category->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="{{ route('food-categories.edit', $category->id) }}" class="btn btn-sm btn-warning mb-1 rounded">Sửa</a>

                            <form action="{{ route('food-categories.destroy', $category->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa danh mục này?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger rounded">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @endforeach

                @if ($foodCategories->isEmpty())
                    <tr>
                        <td colspan="6" class="text-center">Không có danh mục nào</td>
                    </tr>
                @endif
            </tbody>
        </table>
        </div>
    </div>
</div>
@endsection

