@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-header">
    <h3 class="card-title mb-0">
      <i class="fas fa-edit me-2"></i>Cập nhật nhà hàng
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

  <form method="POST" action="{{ route('restaurants.update', [$restaurant->id]) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="card-body">
      <div class="form-group">
        <label for="title">Tên nhà hàng</label>
        <input type="text" value="{{ $restaurant->title }}" class="form-control" name="title" id="title" placeholder="Nhập tên nhà hàng">
      </div>

      <div class="form-group">
        <label for="restaurant_description">Mô tả nhà hàng</label>
        <div class="richtext-wrapper" data-richtext-wrapper>
          <div class="richtext-toolbar btn-group mb-2" role="group" aria-label="Định dạng mô tả">
            <button type="button" class="btn btn-light btn-sm" data-richtext-cmd="bold" title="In đậm">
              <i class="fas fa-bold"></i>
            </button>
            <button type="button" class="btn btn-light btn-sm" data-richtext-cmd="italic" title="In nghiêng">
              <i class="fas fa-italic"></i>
            </button>
            <button type="button" class="btn btn-light btn-sm" data-richtext-cmd="underline" title="Gạch chân">
              <i class="fas fa-underline"></i>
            </button>
            <button type="button" class="btn btn-light btn-sm" data-richtext-cmd="insertUnorderedList" title="Danh sách chấm">
              <i class="fas fa-list-ul"></i>
            </button>
            <button type="button" class="btn btn-light btn-sm" data-richtext-cmd="insertOrderedList" title="Danh sách số">
              <i class="fas fa-list-ol"></i>
            </button>
            <button type="button" class="btn btn-light btn-sm" data-richtext-cmd="formatBlock" data-richtext-value="<p>" title="Đoạn văn">
              <i class="fas fa-paragraph"></i>
            </button>
          </div>
          <div
            class="richtext-editor form-control"
            contenteditable="true"
            data-richtext-editor
            data-target="restaurant_description"
            data-placeholder="Nhập mô tả nhà hàng, có thể in đậm hoặc xuống dòng như Word">{!! old('description', $restaurant->description) !!}</div>
          <textarea
            class="d-none js-richtext"
            name="description"
            id="restaurant_description"
            data-richtext="true"
            rows="5"
            placeholder="Nhập mô tả">{!! old('description', $restaurant->description) !!}</textarea>
        </div>
      </div>


      <div class="form-group">
        <label for="address">Địa chỉ nhà hàng</label>
        <input type="text" value="{{ $restaurant->address }}" class="form-control" name="address" id="address" placeholder="Nhập địa chỉ">
      </div>

      <div class="form-group">
        <label for="phone">Số điện thoại</label>
        <input type="text" value="{{ old('phone', $restaurant->phone) }}" class="form-control" name="phone" id="phone" placeholder="Nhập số điện thoại">
      </div>

      <div class="form-row">
<div class="form-group">
    <label for="opening_date">Ngày Mở Cửa</label>
    <select name="opening_date[]" id="opening_date" class="form-control" multiple>
        <option value="Thứ 2" {{ in_array('Thứ 2', old('opening_date', $restaurant->opening_date ?? [])) ? 'selected' : '' }}>Thứ 2</option>
        <option value="Thứ 3" {{ in_array('Thứ 3', old('opening_date', $restaurant->opening_date ?? [])) ? 'selected' : '' }}>Thứ 3</option>
        <option value="Thứ 4" {{ in_array('Thứ 4', old('opening_date', $restaurant->opening_date ?? [])) ? 'selected' : '' }}>Thứ 4</option>
        <option value="Thứ 5" {{ in_array('Thứ 5', old('opening_date', $restaurant->opening_date ?? [])) ? 'selected' : '' }}>Thứ 5</option>
        <option value="Thứ 6" {{ in_array('Thứ 6', old('opening_date', $restaurant->opening_date ?? [])) ? 'selected' : '' }}>Thứ 6</option>
        <option value="Thứ 7" {{ in_array('Thứ 7', old('opening_date', $restaurant->opening_date ?? [])) ? 'selected' : '' }}>Thứ 7</option>
        <option value="Chủ nhật" {{ in_array('Chủ nhật', old('opening_date', $restaurant->opening_date ?? [])) ? 'selected' : '' }}>Chủ nhật</option>
    </select>
</div>

<div class="form-group">
    <label for="closing_date">Ngày Đóng Cửa</label>
    <select name="closing_date[]" id="closing_date" class="form-control" multiple>
        <option value="Thứ 2" {{ in_array('Thứ 2', old('closing_date', $restaurant->closing_date ?? [])) ? 'selected' : '' }}>Thứ 2</option>
        <option value="Thứ 3" {{ in_array('Thứ 3', old('closing_date', $restaurant->closing_date ?? [])) ? 'selected' : '' }}>Thứ 3</option>
        <option value="Thứ 4" {{ in_array('Thứ 4', old('closing_date', $restaurant->closing_date ?? [])) ? 'selected' : '' }}>Thứ 4</option>
        <option value="Thứ 5" {{ in_array('Thứ 5', old('closing_date', $restaurant->closing_date ?? [])) ? 'selected' : '' }}>Thứ 5</option>
        <option value="Thứ 6" {{ in_array('Thứ 6', old('closing_date', $restaurant->closing_date ?? [])) ? 'selected' : '' }}>Thứ 6</option>
        <option value="Thứ 7" {{ in_array('Thứ 7', old('closing_date', $restaurant->closing_date ?? [])) ? 'selected' : '' }}>Thứ 7</option>
        <option value="Chủ nhật" {{ in_array('Chủ nhật', old('closing_date', $restaurant->closing_date ?? [])) ? 'selected' : '' }}>Chủ nhật</option>
    </select>
</div>
        </div>
            <div class="form-group">
        <label for="open_time">Giờ mở cửa</label>
        <input type="time" name="open_time" value="{{ old('open_time', $restaurant->open_time ? substr($restaurant->open_time, 0, 5) : '') }}" required class="form-control w-auto">
        <small class="form-text text-muted">Định dạng: HH:mm (ví dụ: 08:00, 14:30)</small>
        </div>

        <div class="form-group">
        <label for="close_time">Giờ đóng cửa</label>
        <input type="time" name="close_time" value="{{ old('close_time', $restaurant->close_time ? substr($restaurant->close_time, 0, 5) : '') }}" required class="form-control w-auto">
        <small class="form-text text-muted">Định dạng: HH:mm (ví dụ: 20:00, 23:30)</small>
        </div>
        <div class="form-group">
        <label for="exampleTnputPassword1">Danh mục nhà hàng</label>
        <select name="category_id" class="form-control">
          @foreach ($categories as $key => $category)
          <option {{ $category->id == $restaurant->category_id ? 'selected' : '' }}
            value="{{ $category->id }}">
            {{ $category->title }}
          </option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label for="restaurant_time">Tổng ngày hoạt động (nếu có)</label>
        <input type="text" value="{{ $restaurant->restaurant_time }}" class="form-control" name="restaurant_time" id="restaurant_time" placeholder="Tổng số ngày hoạt động">
      </div>

      <div class="form-group">
        <label for="image">Ảnh nhà hàng</label>
        <div class="custom-file">
          <input type="file" name="image" class="custom-file-input" id="image">
          <label class="custom-file-label" for="image">{{ $restaurant->image ?? 'Chọn ảnh' }}</label>
        </div>
        @if ($restaurant->image)
          <div class="mt-2">
            <img height="80" width="80" src="{{ asset('uploads/restaurants/' . $restaurant->image) }}" alt="Hình" class="rounded" style="object-fit:cover;">
          </div>
        @endif
      </div>

      <div class="form-check mt-3">
        <input type="checkbox" value="mo_cua" {{ $restaurant->status == 'mo_cua' ? 'checked' : '' }} name="status" class="form-check-input" id="status">
        <label class="form-check-label" for="status">Đang hoạt động</label>
      </div>
    </div>

    <div class="card-footer d-flex justify-content-between">
  <a href="{{ restaurant_list_route() }}" class="btn btn-secondary">← Quay lại</a>
  <button type="submit" class="btn btn-primary">Cập nhật</button>
    </div>
  </form>
</div>
@endsection
