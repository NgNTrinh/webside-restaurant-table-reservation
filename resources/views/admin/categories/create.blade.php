@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title mb-0">
            <i class="fas fa-plus-circle me-2"></i>Tạo danh mục mới
        </h3>
    </div>

    {{-- Hiển thị lỗi --}}
    @if ($errors->any())
        <div class="alert alert-danger mt-2">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('categories.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="card-body">
            <div class="form-group">
                <label for="title">Tiêu đề</label>
                <input 
                    type="text" 
                    class="form-control @error('title') is-invalid @enderror" 
                    name="title" 
                    id="title" 
                    value="{{ old('title') }}" 
                    placeholder="Nhập tiêu đề danh mục"
                >
                @error('title')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Mô tả <span class="text-danger">*</span></label>
                <input 
                    type="text" 
                    class="form-control @error('description') is-invalid @enderror" 
                    name="description" 
                    id="description" 
                    value="{{ old('description') }}" 
                    placeholder="Nhập mô tả danh mục"
                    required
                    maxlength="220"
                >
                @error('description')
                    <small class="text-danger d-block">{{ $message }}</small>
                @enderror
                <small class="form-text text-muted">Tối đa 220 ký tự</small>
            </div>

            <div class="form-group">
                <label for="image">Hình ảnh</label>
                <div class="input-group">
                    <input 
                        type="file" 
                        name="image" 
                        class="form-control-file @error('image') is-invalid @enderror" 
                        id="image"
                    >
                </div>
                @error('image')
                    <small class="text-danger d-block">{{ $message }}</small>
                @enderror
            </div>

          {{--    <div class="form-group">
                <label for="exampleInputFile">Thuộc danh mục</label>
                <select class="form-control" name="category_parent">
                    <option value="0">----root----</option>
                    @foreach ($categories as $key => $category )
                    <option value="{{ $category->id }}">{{ $category->title }}</option>
                    @endforeach
                </select>
            </div>  --}}

            <div class="form-group">
                <label for="exampleInputFile">Thuộc danh mục</label>
                <select class="form-control" name="category_parent">
                    <option value="0">----root----</option>
                    @foreach ($categories as $key => $val )
                    <option value="{{ $val->id }}">
                        @php
                        $str = '';
                        for($i = 0; $i < $val ->level; $i++) {
                        echo $str;
                        $str .= '-- ';
                        }
                        @endphp
                    {{ $val->title }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-check">
                <input 
                    type="checkbox" 
                    value="1" 
                    name="status" 
                    class="form-check-input" 
                    id="status"
                    {{ old('status') ? 'checked' : '' }}
                >
                <label class="form-check-label" for="status">Hiển thị</label>
            </div>
            
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Tạo</button>
        </div>
    </form>
</div>
@endsection
