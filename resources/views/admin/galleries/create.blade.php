@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title mb-0">
            <i class="fas fa-images me-2"></i>Thêm hình ảnh cho nhà hàng: <strong>{{ $restaurant->title }}</strong>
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

    <form method="POST" action="{{ route('gallery.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="restaurant_id" value="{{ $restaurant->id }}">

        <div class="card-body">
            <div class="form-group">
                <label class="form-label" for="title">Tiêu đề</label>
                <input 
                    type="text" 
                    class="form-control @error('title') is-invalid @enderror" 
                    name="title" 
                    id="title" 
                    value="{{ old('title') }}" 
                    placeholder="Enter category title"
                >
                @error('title')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="image">Hình ảnh (có thể chọn nhiều)</label>
                <div class="input-group">
                    <input 
                        type="file" 
                        required name="image[]" 
                        multiple class="form-control-file @error('image') is-invalid @enderror" 
                        id="image"
                    >
                </div>
                @error('image')
                    <small class="text-danger d-block">{{ $message }}</small>
                @enderror
            </div>

        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-1"></i>Thêm hình ảnh
            </button>
        </div>
    </form>
</div>

<div class="card mt-4">
    <div class="card-header">
        <h3 class="card-title mb-0">
            <i class="fas fa-images me-2"></i>Danh sách hình ảnh
        </h3>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Image</th>
                    <th>Manage</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($galleries as $key => $gal)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $gal->title }}</td>
                        <td>
                            <img src="{{ asset('uploads/galleries/' . $gal->image) }}" height="80" width="80" alt="Hình">
                        </td>
                        <td>
                            <form action="{{ route('gallery.destroy', $gal->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có muốn xóa không?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger rounded">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @endforeach

                @if ($galleries->isEmpty())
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
