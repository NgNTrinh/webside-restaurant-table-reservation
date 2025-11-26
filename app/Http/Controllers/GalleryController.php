<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Restaurant;
use App\Models\Gallery;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required',
            'image.*' => 'required|image|mimes:jpeg,png,jpg,gif,webp',
            'restaurant_id' => 'required',
        ], [
            'title.required' => 'Yêu cầu nhập tiêu đề!',
            'image.*.required' => 'Yêu cầu chọn hình ảnh!',
            'image.*.image' => 'File không hợp lệ!',
        ]);
    
        if ($request->hasFile('image')) {
            foreach ($request->file('image') as $get_image) {
                $gallery = new Gallery();
                $gallery->title = $data['title'];
                $gallery->restaurant_id = $data['restaurant_id'];
    
                $name_image = pathinfo($get_image->getClientOriginalName(), PATHINFO_FILENAME);
                $new_image = $name_image . rand(0, 999) . '.' . $get_image->getClientOriginalExtension();
                $get_image->move(public_path('uploads/galleries'), $new_image);
    
                $gallery->image = $new_image;
                $gallery->save();
            }
    
            toastr()->success('Thêm ảnh thành công!', 'Thành công');
            return redirect()->back();
        }
    
        toastr()->error('Không có ảnh nào được tải lên!', 'Lỗi');
        return redirect()->back();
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
        $galleries = Gallery::where('restaurant_id',$id)->get();
        $restaurant = Restaurant::find($id);
        return view('admin.galleries.create', data: compact('restaurant', 'id','galleries'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $gallery = Gallery::find($id)-> delete();
        return redirect()->back()->with('success', 'Nhà hàng đã được xóa thành công!');
    }
}
