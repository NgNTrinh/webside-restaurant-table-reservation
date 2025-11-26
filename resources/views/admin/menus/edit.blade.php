@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title mb-0">
            <i class="fas fa-edit me-2"></i>Chỉnh sửa món ăn: {{ $menu->name }}
        </h3>
    </div>
    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('menu.update', [$menu->id]) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="food_category_id">Danh mục món ăn</label>
                <select name="food_category_id" class="form-control">
                    <option value="">-- Chọn danh mục --</option>
                    @foreach($foodCategories as $category)
                        <option value="{{ $category->id }}" {{ old('food_category_id', $menu->food_category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="name">Tên món ăn</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $menu->name) }}" required>
            </div>

            <div class="form-group">
                <label for="price">Giá món ăn</label>
                <input type="number" name="price" class="form-control" value="{{ old('price', $menu->price) }}" step="0.01" required>
            </div>

            <div class="form-group">
                <label for="image">Hình ảnh</label>
                <input type="file" name="image" class="form-control-file">
                @if ($menu->image)
                    <img src="{{ asset('uploads/menus/' . $menu->image) }}" width="80" height="80" alt="Xem trước" class="rounded" style="object-fit:cover;">
                @endif
            </div>

            <div class="form-group">
                <label for="description">Mô tả</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description', $menu->description) }}</textarea>
            </div>

            <div class="form-group">
                <label for="status">Trạng thái</label>
                <select name="status" class="form-control">
                    <option value="available" {{ $menu->status == 'available' ? 'selected' : '' }}>Hiện</option>
                    <option value="unavailable" {{ $menu->status == 'unavailable' ? 'selected' : '' }}>Ẩn</option>
                </select>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">Cập nhật món ăn</button>
            </div>
        </form>
    </div>
</div>
@endsection
