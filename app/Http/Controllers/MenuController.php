<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Restaurant;
use App\Models\FoodCategory;

class MenuController extends Controller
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
public function create($restaurant_id)
{
    $foodCategories = FoodCategory::orderBy('name', 'ASC')->get();
    return view('admin.menus.create', compact('restaurant_id', 'foodCategories'));
}


public function menuByRestaurant($restaurant_id)
{
    $menus = Menu::with('foodCategory')->where('restaurant_id', $restaurant_id)->get();
    $restaurant = Restaurant::findOrFail($restaurant_id);
    return view('admin.menus.index', compact('menus', 'restaurant'));
}

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    $request->validate([
        'restaurant_id' => 'required|exists:restaurants,id',
        'food_category_id' => 'nullable|exists:food_categories,id',
        'name' => 'required|string|max:255',
        'price' => 'required|numeric|min:0',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'description' => 'nullable|string',
        'status' => 'required|string',
    ]);

    $menu = new Menu();
    $menu->restaurant_id = $request->restaurant_id;
    $menu->food_category_id = $request->food_category_id;
    $menu->name = $request->name;
    $menu->price = $request->price;
    $menu->description = $request->description;
    $menu->status = $request->status;

    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $image_name = time() . '_' . $image->getClientOriginalName();
        $image->move(public_path('uploads/menus'), $image_name);
        $menu->image = $image_name;
    }

    $menu->save();

    return redirect()->route('restaurants.index')->with('success', 'Thêm món thành công!');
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
public function edit($id)
{
    $menu = Menu::findOrFail($id);
    $foodCategories = FoodCategory::orderBy('name', 'ASC')->get();
    return view('admin.menus.edit', compact('menu', 'foodCategories'));
}

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, $id)
{
    $menu = Menu::findOrFail($id);

    // Validate dữ liệu
    $request->validate([
        'food_category_id' => 'nullable|exists:food_categories,id',
        'name' => 'required|string|max:255',
        'price' => 'required|numeric|min:0',
        'description' => 'nullable|string',
        'status' => 'required|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    // Cập nhật dữ liệu
    $menu->update([
        'food_category_id' => $request->food_category_id,
        'name' => $request->name,
        'price' => $request->price,
        'description' => $request->description,
        'status' => $request->status,
    ]);

    // Nếu có ảnh mới, cập nhật ảnh món ăn
    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $image_name = time() . '_' . $image->getClientOriginalName();
        $image->move(public_path('uploads/menus'), $image_name);
        $menu->image = $image_name;
    }

    $menu->save(); // Lưu lại

    return redirect()->route('menu.byRestaurant', [$menu->restaurant_id])->with('success', 'Cập nhật món ăn thành công!');
}


    /**
     * Remove the specified resource from storage.
     */
public function destroy($id)
{
    $menu = Menu::findOrFail($id);
    $restaurantId = $menu->restaurant_id;
    
    // Xóa món ăn
    $menu->delete();

    return redirect()->route('menu.byRestaurant', [$restaurantId])->with('success', 'Xóa món ăn thành công!');
}

}
