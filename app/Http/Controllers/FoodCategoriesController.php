<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FoodCategory;
use Illuminate\Support\Str;

class FoodCategoriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $foodCategories = FoodCategory::orderBy('id', 'DESC')->get();
        return view('admin.food_categories.index', compact('foodCategories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.food_categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|unique:food_categories|max:255',
            'description' => 'nullable|string',
        ], [
            'name.required' => 'Yêu cầu nhập tên danh mục!',
            'name.unique' => 'Tên danh mục đã tồn tại!',
        ]);

        $foodCategory = new FoodCategory();
        $foodCategory->name = $data['name'];
        $foodCategory->slug = Str::slug($data['name']);
        $foodCategory->description = $data['description'] ?? null;
        $foodCategory->save();

        return redirect()->route('food-categories.index')->with('success', 'Thêm danh mục món ăn thành công!');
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
        $foodCategory = FoodCategory::findOrFail($id);
        return view('admin.food_categories.edit', compact('foodCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $foodCategory = FoodCategory::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|max:255|unique:food_categories,name,' . $id,
            'description' => 'nullable|string',
        ], [
            'name.required' => 'Yêu cầu nhập tên danh mục!',
            'name.unique' => 'Tên danh mục đã tồn tại!',
        ]);

        $foodCategory->name = $data['name'];
        $foodCategory->slug = Str::slug($data['name']);
        $foodCategory->description = $data['description'] ?? null;
        $foodCategory->save();

        return redirect()->route('food-categories.index')->with('success', 'Cập nhật danh mục món ăn thành công!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $foodCategory = FoodCategory::findOrFail($id);
        $foodCategory->delete();

        return redirect()->route('food-categories.index')->with('success', 'Xóa danh mục món ăn thành công!');
    }
}
