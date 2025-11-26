@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-header">
    <h3 class="card-title mb-0">
      <i class="fas fa-edit me-2"></i>Cập nhật danh mục
    </h3>
  </div>

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul>
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('categories.update', [$category->id]) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="card-body">
      <div class="form-group">
        <label for="title">Tiêu đề</label>
        <input type="text" class="form-control" value="{{ $category->title }}" name="title" id="title" placeholder="Nhập tiêu đề...">
      </div>

      <div class="form-group">
        <label for="description">Mô tả</label>
        <input type="text" class="form-control" value="{{ $category->description }}" name="description" id="description" placeholder="Nhập mô tả...">
      </div>

      <div class="form-group">
        <label for="image">Ảnh</label>
        <div class="custom-file">
          <input type="file" name="image" class="custom-file-input" id="image">
          <label class="custom-file-label" for="image">Chọn ảnh</label>
        </div>

        @if ($category->image)
          <div class="mt-2">
            <img height="80" width="80" src="{{ asset('uploads/categories/' . $category->image) }}" alt="Hình" class="rounded" style="object-fit:cover;">
          </div>
        @endif
      </div>

      <div class="form-group">
                <label for="exampleInputFile">Thuộc danh mục</label>
                <select class="form-control" name="category_parent">
                    <option value="0">----root----</option>
                    @foreach ($categories as $key => $val )
                    <option {{ $val->id == $category ->category_parent ? 'selected':'' }}
                       value="{{ $val->id }}">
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

      <div class="form-check mt-3">
        <input type="checkbox" value="1" {{ $category->status == 1 ? 'checked' : '' }} name="status" class="form-check-input" id="status">
        <label class="form-check-label" for="status">Kích hoạt</label>
      </div>
    </div>

    <div class="card-footer">
      <button type="submit" class="btn btn-primary">Cập nhật</button>
    </div>
  </form>
</div>
@endsection
