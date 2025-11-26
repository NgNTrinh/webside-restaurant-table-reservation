<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Restaurant;
use App\Models\Category;
use Str;

class RestaurantsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index()
{
    if (auth()->user()->role == 'restaurant') {
        // Nhà hàng chỉ thấy nhà hàng của chính họ
        $restaurants = Restaurant::with('category')
            ->where('user_id', auth()->id())
            ->orderBy('id','DESC')->get();
    } else {
        // Admin thấy tất cả
        $restaurants = Restaurant::with('category')->orderBy('id','DESC')->get();
    }

    return view('admin.restaurants.index', compact('restaurants'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::orderBy('id','DESC')->get();
        return view('admin.restaurants.create', data: compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|unique:restaurants|max:255',
            'description' => 'required|max:10000',
            'address' => 'required|max:255',
            'phone' => 'nullable|string|max:20',
            'category_id' => 'required',
        'opening_date' => 'required|array',
        'closing_date' => 'required|array',
            'open_time' => ['required', 'regex:/^([0-1]\d|2[0-3]):([0-5]\d)$/'],
            'close_time' => ['required', 'regex:/^([0-1]\d|2[0-3]):([0-5]\d)$/'],
            'restaurant_time' => 'nullable|string|max:100',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ], [
            'title.required' => 'Yêu cầu nhập tên nhà hàng!',
            'title.unique' => 'Tên nhà hàng đã tồn tại!',
            'description.required' => 'Yêu cầu nhập mô tả!',
            'address.required' => 'Yêu cầu nhập địa chỉ!',
        'opening_date.required' => 'Yêu cầu nhập ngày mở cửa!',
        'closing_date.required' => 'Yêu cầu nhập ngày đóng cửa!',
            'open_time.required' => 'Yêu cầu nhập giờ mở cửa!',
            'open_time.regex' => 'Giờ mở cửa phải có định dạng HH:mm (ví dụ: 08:00, 14:30)!',
            'close_time.required' => 'Yêu cầu nhập giờ đóng cửa!',
            'close_time.regex' => 'Giờ đóng cửa phải có định dạng HH:mm (ví dụ: 20:00, 23:30)!',
            'image.required' => 'Yêu cầu chọn ảnh!',
            'image.image' => 'File phải là ảnh!',
        ]);
    
        $restaurant = new Restaurant();
        $restaurant->user_id = auth()->id();
        $restaurant->title = $data['title'];
        $restaurant->slug = Str::slug($data['title']);
        $restaurant->description = $data['description'];
        $restaurant->address = $data['address'];
        $restaurant->phone = $data['phone'] ?? null;
    // Lưu ngày mở cửa và đóng cửa dưới dạng chuỗi
    $restaurant->opening_date = implode(',', $data['opening_date']);
    $restaurant->closing_date = implode(',', $data['closing_date']);
        $restaurant->open_time = $data['open_time'];
        $restaurant->close_time = $data['close_time'];
        $restaurant->category_id = $data['category_id'];
        $restaurant->restaurant_time = $data['restaurant_time'] ?? null;
        $restaurant->restaurant_code = rand(0000,9999);
    
        // Trạng thái: checkbox có hoặc không
        $restaurant->status = $request->has('status') ? 'mo_cua' : 'dong_cua';
    
        // Upload hình ảnh
        $get_image = $request->file('image');
        $path = 'uploads/restaurants/';
        $get_name_image = $get_image->getClientOriginalName();
        $name_image = pathinfo($get_name_image, PATHINFO_FILENAME);
        $new_image = $name_image . rand(0, 999) . '.' . $get_image->getClientOriginalExtension();
        $get_image->move(public_path($path), $new_image);
        $restaurant->image = $new_image;
    
        $restaurant->save();
    
        return redirect()->route('restaurants.index')->with('success', 'Nhà hàng đã được tạo thành công!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
public function edit(string $id)
{
    $restaurant = Restaurant::findOrFail($id);
        logger('User role: ' . auth()->user()->role);
    logger('User ID: ' . auth()->id());
    logger('Restaurant User ID: ' . $restaurant->user_id);

    // 👇 Check quyền truy cập
    if (auth()->user()->role !== 'admin' && $restaurant->user_id !== auth()->id()) {
        abort(403, 'Không có quyền truy cập');
    }

    $categories = Category::orderBy('id','DESC')->get();
    $restaurant->opening_date = explode(',', $restaurant->opening_date ?? '');
    $restaurant->closing_date = explode(',', $restaurant->closing_date ?? '');
    return view('admin.restaurants.edit', compact('restaurant','categories')); 
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'title' => 'required|max:255|unique:restaurants,title,' . $id,
            'description' => 'required|max:10000',
            'address' => 'required|max:255',
            'phone' => 'nullable|string|max:20',
            'category_id' => 'required',
        'opening_date' => 'required|array',
        'closing_date' => 'required|array',
            'open_time' => ['required', 'regex:/^([0-1]\d|2[0-3]):([0-5]\d)$/'],
            'close_time' => ['required', 'regex:/^([0-1]\d|2[0-3]):([0-5]\d)$/'],
            'restaurant_time' => 'nullable|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ], [
            'title.required' => 'Yêu cầu nhập tên nhà hàng!',
            'title.unique' => 'Tên nhà hàng đã tồn tại!',
            'description.required' => 'Yêu cầu nhập mô tả!',
            'address.required' => 'Yêu cầu nhập địa chỉ!',
        'opening_date.required' => 'Yêu cầu nhập ngày mở cửa!',
        'closing_date.required' => 'Yêu cầu nhập ngày đóng cửa!',
            'open_time.required' => 'Yêu cầu nhập giờ mở cửa!',
            'open_time.regex' => 'Giờ mở cửa phải có định dạng HH:mm (ví dụ: 08:00, 14:30)!',
            'close_time.required' => 'Yêu cầu nhập giờ đóng cửa!',
            'close_time.regex' => 'Giờ đóng cửa phải có định dạng HH:mm (ví dụ: 20:00, 23:30)!',
            'image.image' => 'File phải là ảnh!',
        ]);
    
        $restaurant = Restaurant::findOrFail($id);
            if (auth()->user()->role !== 'admin' && $restaurant->user_id !== auth()->id()) {
        abort(403, 'Không có quyền cập nhật nhà hàng này');
    }
        $restaurant->fill([
            'title' => $data['title'],
            'slug' => Str::slug($data['title']),
            'description' => $data['description'],
            'address' => $data['address'],
            'phone' => $data['phone'] ?? null,
        // Cập nhật các ngày đã chọn
        'opening_date' => implode(',', $data['opening_date']),
        'closing_date' => implode(',', $data['closing_date']),
            'open_time' => $data['open_time'],
            'close_time' => $data['close_time'],
            'category_id' => $data['category_id'],
            'restaurant_time' => $data['restaurant_time'] ?? null,
            'restaurant_code' => $restaurant->restaurant_code,
            'status' => $request->has('status') ? 'mo_cua' : 'dong_cua',
        ]);
    
        // Upload ảnh mới nếu có
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $newImageName = $filename . rand(0, 999) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/restaurants'), $newImageName);
            $restaurant->image = $newImageName;
        }
    
        $restaurant->save();
    // Redirect theo role
    if (auth()->user()->role === 'admin') {
        return redirect()->route('restaurants.index')->with('success', 'Nhà hàng đã được sửa thành công!');
    } else {
        return redirect()->route('restaurants.my')->with('success', 'Nhà hàng đã được sửa thành công!');
    }
    }    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
$restaurant = Restaurant::findOrFail($id);
if (auth()->user()->role !== 'admin' && $restaurant->user_id !== auth()->id()) {
    abort(403, 'Không có quyền xóa nhà hàng này');
}

$restaurant->delete();
    // Redirect theo role
    if (auth()->user()->role === 'admin') {
        return redirect()->route('restaurants.index')->with('success', 'Nhà hàng đã được xóa thành công!');
    } else {
        return redirect()->route('restaurants.my')->with('success', 'Nhà hàng đã được xóa thành công!');
    }



    }

    public function myRestaurants()
{
    $restaurants = Restaurant::with('category')
        ->where('user_id', auth()->id())
        ->orderBy('id', 'DESC')->get();

    return view('admin.restaurants.index', compact('restaurants'));
}
}
