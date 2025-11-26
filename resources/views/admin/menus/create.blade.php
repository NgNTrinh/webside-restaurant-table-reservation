@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title mb-0">
            <i class="fas fa-plus-circle me-2"></i>Thêm món ăn cho nhà hàng
        </h3>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger mt-2">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('menu.store') }}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="restaurant_id" value="{{ $restaurant_id }}">
    
    <div class="card-body">
        <div class="form-group">
            <label for="food_category_id">Danh mục món ăn</label>
            <select name="food_category_id" class="form-control">
                <option value="">-- Chọn danh mục --</option>
                @foreach($foodCategories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="name">Tên món ăn</label>
            <input type="text" name="name" class="form-control" placeholder="Tên món ăn" required>
        </div>
        <div class="form-group">
            <label for="price">Giá tiền</label>
            <input type="number" name="price" class="form-control" step="0.01" placeholder="Giá món" required>
        </div>
        <div class="form-group">
            <label for="image">Hình ảnh</label>
            <input type="file" name="image" class="form-control-file">
        </div>
        <div class="form-group">
            <label for="description">Mô tả</label>
            <textarea name="description" class="form-control" rows="3" placeholder="Mô tả món ăn"></textarea>
        </div>
        <div class="form-group">
            <label for="status">Trạng thái</label>
            <select name="status" class="form-control">
                <option value="available">Hiện</option>
                <option value="unavailable">Ẩn</option>
            </select>
        </div>
    </div>

    <div class="card-footer">
        <button type="submit" class="btn btn-primary">Thêm món</button>
    </div>
</form>
</div>
@endsection
