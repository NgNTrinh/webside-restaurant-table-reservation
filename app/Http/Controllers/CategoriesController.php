<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;

class CategoriesController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('id', 'DESC')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        //$categories = Category::orderBy('id','DESC')->get();
        $categories = $this-> getCategotiesProduct();
        return view('admin.categories.create', compact('categories'));
    }

    public function getCategotiesProduct(){
        $categories = Category::orderBy('id','DESC')->get();
        $listCategory = [];
        Category::recursive( $categories, $parents = 0, $level = 1, $listCategory);
        return $listCategory;
    }

    public function store(Request $request)
    {
        // Debug: Kiểm tra giá trị description trước khi validate
        $description = $request->input('description');
        
        $data = $request->validate([
            'title' => 'required|unique:categories|max:255',
            'description' => 'required|string|max:220|min:1',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif',
            'category_parent' => 'required',
        ], [
            'title.required' => 'Yêu cầu nhập tiêu đề!',
            'title.unique' => 'Tiêu đề đã có, vui lòng không trùng!',
            'description.required' => 'Yêu cầu nhập mô tả!',
            'description.string' => 'Mô tả phải là chuỗi ký tự!',
            'description.max' => 'Mô tả không được vượt quá 220 ký tự!',
            'description.min' => 'Mô tả không được để trống!',
            'image.required' => 'Yêu cầu chọn hình ảnh!',
            'category_parent.required' => 'Yêu cầu chọn danh mục cha!',
        ]);

        // Đảm bảo description không phải là chuỗi rỗng sau khi trim
        $description = trim($data['description']);
        if (empty($description)) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['description' => 'Mô tả không được để trống hoặc chỉ có khoảng trắng!']);
        }

        $category = new Category();
        $category->title = $data['title'];
        $category->category_parent = $data['category_parent'];
        $category->description = $description;
        // Xử lý status: checkbox nếu không được chọn sẽ không gửi lên, mặc định là 0
        $category->status = $request->has('status') ? 1 : 0;
        $category->slug = Str::slug($data['title']);

        // Upload ảnh
        $get_image = $request->file('image');
        $name_image = pathinfo($get_image->getClientOriginalName(), PATHINFO_FILENAME);
        $new_image = $name_image . rand(0, 999) . '.' . $get_image->getClientOriginalExtension();
        $get_image->move(public_path('uploads/categories'), $new_image);
        $category->image = $new_image;

        $category->save();

        toastr()->success('Thêm danh mục thành công', 'Thành công');
        return redirect()->route('categories.index');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        $categories = $this-> getCategotiesProduct();
        return view('admin.categories.edit', compact('category', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $data = $request->validate([
            'title' => 'required|max:255|unique:categories,title,' . $id,
            'description' => 'required|max:220',
            'category_parent' => 'required',
        ], [
            'title.required' => 'Yêu cầu nhập tiêu đề!',
            'title.unique' => 'Tiêu đề đã có, vui lòng không trùng!',
            'description.required' => 'Yêu cầu nhập mô tả!',
        ]);

        $category->title = $data['title'];
        $category->category_parent = $data['category_parent'];
        $category->description = $data['description'];
        // Xử lý status: checkbox nếu không được chọn sẽ không gửi lên, mặc định là 0
        $category->status = $request->has('status') ? 1 : 0;
        $category->slug = Str::slug($data['title']);

        // Cập nhật ảnh nếu có
        if ($request->hasFile('image')) {
            $get_image = $request->file('image');
            $name_image = pathinfo($get_image->getClientOriginalName(), PATHINFO_FILENAME);
            $new_image = $name_image . rand(0, 999) . '.' . $get_image->getClientOriginalExtension();
            $get_image->move(public_path('uploads/categories'), $new_image);
            $category->image = $new_image;
        }

        $category->save();

        toastr()->success('Cập nhật thành công', 'Thành công');
        return redirect()->route('categories.index');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->route('categories.index');
    }
}
