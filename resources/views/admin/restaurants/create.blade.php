@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-header">
    <h3 class="card-title mb-0">
      <i class="fas fa-plus-circle me-2"></i>Tạo nhà hàng mới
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

  <form method="POST" action="{{ route('restaurants.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="card-body">
      <div class="form-group">
        <label for="title">Tên nhà hàng</label>
        <input type="text" class="form-control" name="title" id="title" placeholder="Nhập tên nhà hàng">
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
            data-placeholder="Nhập mô tả nhà hàng, có thể in đậm hoặc xuống dòng như Word">{!! old('description', '') !!}</div>
          <textarea
            name="description"
            id="restaurant_description"
            class="d-none js-richtext"
            data-richtext="true"
            rows="5"
            placeholder="Nhập mô tả">{!! old('description', '') !!}</textarea>
        </div>
      </div>


      <div class="form-group">
        <label for="address">Địa chỉ nhà hàng</label>
        <input type="text" class="form-control" name="address" id="address" placeholder="Nhập địa chỉ">
      </div>

      <div class="form-group">
        <label for="phone">Số điện thoại</label>
        <input type="text" class="form-control" name="phone" id="phone" placeholder="Nhập số điện thoại" value="{{ old('phone') }}">
      </div>

<div class="form-row">
    <div class="form-group col-md-6">
        <label for="opening_date">Ngày mở cửa</label>
        <select class="form-control" name="opening_date[]" id="opening_date" multiple required>
        @foreach (['Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7', 'Chủ nhật'] as $day)
            <option value="{{ $day }}" 
                {{ in_array($day, old('opening_date', [])) ? 'selected' : '' }}>
                {{ $day }}
            </option>
        @endforeach
        </select>
    </div>

    <div class="form-group col-md-6">
        <label for="closing_date">Ngày đóng cửa</label>
        <select class="form-control" name="closing_date[]" id="closing_date" multiple required>
          @foreach (['Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7', 'Chủ nhật'] as $day)
              <option value="{{ $day }}" 
                  {{ in_array($day, old('closing_date', [])) ? 'selected' : '' }}>
                  {{ $day }}
              </option>
          @endforeach
        </select>
    </div>
</div>
    <div class="form-row">
      <div class="form-group col-md-6">
        <label for="open_time">Giờ mở cửa</label>
        <input type="time" class="form-control" name="open_time" id="open_time" value="{{ old('open_time', $restaurant->open_time ?? '') }}">
      </div>
      <div class="form-group col-md-6">
        <label for="close_time">Giờ đóng cửa</label>
        <input type="time" class="form-control" name="close_time" id="close_time" value="{{ old('close_time', $restaurant->close_time ?? '') }}">
      </div>
    </div>

      <div class="form-group">
        <label for="exampleTnputPassword1">Danh mục nhà hàng</label>
        <select name="category_id"class="form-control">
          @foreach ($categories as $key => $category)
          <option value="{{ $category-> id }}">{{ $category -> title }}</option>
          @endforeach
        </select>
      </div>


      <div class="form-group">
        <label for="restaurant_time">Tổng giờ hoạt động (nếu có)</label>
        <input type="text" class="form-control" name="restaurant_time" id="restaurant_time" placeholder="Tổng số ngày hoạt động">
      </div>

      <div class="form-group">
        <label for="image">Ảnh nhà hàng</label>
        <div class="custom-file">
          <input type="file" name="image" class="custom-file-input" id="image">
          <label class="custom-file-label" for="image">Chọn ảnh</label>
        </div>
      </div>

      <div class="form-check mt-3">
        <input type="checkbox" value="mo_cua" name="status" class="form-check-input" id="status">
        <label class="form-check-label" for="status">Đang hoạt động</label>
      </div>
    </div>
    </div>

    <div class="card-footer d-flex justify-content-between">
      <a href="{{ restaurant_list_route() }}" class="btn btn-secondary">← Quay lại</a>
      <button type="submit" class="btn btn-primary">Tạo mới</button>
    </div>
  </form>
</div>
@endsection

