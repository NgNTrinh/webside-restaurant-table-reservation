@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title mb-0">
            <i class="fas fa-plus-circle me-2"></i>Thêm danh mục món ăn mới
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

    <form method="POST" action="{{ route('food-categories.store') }}">
        @csrf
        <div class="card-body">
            <div class="form-group">
                <label for="name">Tên danh mục <span class="text-danger">*</span></label>
                <input 
                    type="text" 
                    class="form-control @error('name') is-invalid @enderror" 
                    name="name" 
                    id="name" 
                    value="{{ old('name') }}" 
                    placeholder="Nhập tên danh mục món ăn"
                    required
                >
                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Mô tả</label>
                <textarea 
                    class="form-control @error('description') is-invalid @enderror" 
                    name="description" 
                    id="description" 
                    rows="3"
                    placeholder="Nhập mô tả danh mục (tùy chọn)"
                >{{ old('description') }}</textarea>
                @error('description')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Thêm danh mục</button>
            <a href="{{ route('food-categories.index') }}" class="btn btn-secondary">Hủy</a>
        </div>
    </form>
</div>
@endsection

