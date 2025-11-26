@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h3 class="card-title mb-0">
      <i class="fas fa-utensils me-2"></i>Danh sách nhà hàng
    </h3>
    <a href="{{ route('restaurants.create') }}" class="btn btn-primary btn-sm">
      <i class="fas fa-plus me-1"></i>Thêm nhà hàng
    </a>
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
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-striped" id="myTable">
        <thead>
      <tr>
        <th>#</th>
        <th>Gallery</th>
        <th>Table</th>
        <th>Menu</th>
        <th>Tên nhà hàng</th>
        <th>Danh mục</th>
        <th>Hình ảnh</th>
        <th>Mô tả</th>
        <th>Slug</th>
        <th>Địa chỉ</th>
        <th>Số điện thoại</th>
        <th>Code nhà hàng</th>
        <th>Ngày mở cửa</th>
        <th>Ngày đóng cửa</th>
        <th>Giờ mở</th>
        <th>Giờ đóng</th>
        <th>Trạng thái</th>
        <th>Quản lý</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($restaurants as $key => $restaurant)
        <tr>
          <th>{{ $key + 1 }}</th>
          <th scope="row"><a href="{{ route('gallery.edit',[$restaurant-> id]) }}">Thêm ảnh</a></th>
          <th scope="row"><a href="{{ route('table.create', $restaurant->id) }}">Thêm bàn</a></th>
          <th scope="row">
              <a href="{{ route('menu.create', [$restaurant->id]) }}" class="btn btn-primary btn-sm mb-1">Thêm món</a>
              <a href="{{ route('menu.byRestaurant', [$restaurant->id]) }}" class="btn btn-info btn-sm">Xem menu</a>
          </th>
          <td>{{ $restaurant->title }}</td>
          <td>{{ $restaurant->category->title }}</td>
          <td>
            <img height="40" width="40" src="{{ asset('uploads/restaurants/' . $restaurant->image) }}" alt="restaurant image" class="rounded" style="object-fit:cover;">
          </td>
<td>{{ \Illuminate\Support\Str::limit(strip_tags($restaurant->description), 50) }}</td>
          <td>{{ $restaurant->slug }}</td>
          <td>{{ $restaurant->address }}</td>
          <td>{{ $restaurant->phone ?? '---' }}</td>
          <td>{{ $restaurant->restaurant_code }}</td>
          <td>
              @foreach(explode(',', $restaurant->opening_date) as $day)
                  <span class="badge badge-success">{{ $day }}</span>
              @endforeach
          </td>
          <td>
              @foreach(explode(',', $restaurant->closing_date) as $day)
                  <span class="badge badge-danger">{{ $day }}</span>
              @endforeach
          </td>

          <td>{{ $restaurant->open_time }}</td>
          <td>{{ $restaurant->close_time }}</td>
          <td>
            @if ($restaurant->status == 'mo_cua')
              <span class="text text-success">Mở cửa</span>
            @else
              <span class="text text-danger">Đóng cửa</span>
            @endif
          </td>
          <td>
<div class="d-flex gap-2">
  @if(auth()->user()->role === 'admin' || $restaurant->user_id === auth()->id())
    <a href="{{ route('restaurants.edit', [$restaurant->id]) }}" class="btn btn-sm btn-warning rounded" title="Sửa">
      Sửa
    </a>
    <form onsubmit="return confirm('Bạn có muốn xóa nhà hàng này không?');" action="{{ route('restaurants.destroy', [$restaurant->id]) }}" method="POST">
      @csrf
      @method('DELETE')
      <button type="submit" class="btn btn-sm btn-danger rounded" title="Xóa">
        Xóa
      </button>
    </form>
  @endif
</div>

        </td>
        </tr>
      @endforeach
    </tbody>
  </table>
    </div>
  </div>
</div>
@endsection
