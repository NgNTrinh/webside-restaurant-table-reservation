<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Table;
use App\Models\Restaurant;

class TableController extends Controller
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
public function create($restaurantId)
{
    $restaurant = Restaurant::findOrFail($restaurantId);
    $tables = Table::where('restaurant_id', $restaurantId)->get();
    return view('admin.tables.create', compact('restaurant', 'tables'));
}
    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request, $restaurantId)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'type' => 'required|in:indoor,outdoor,VIP',
        'seats' => 'required|integer|min:1',
        'status' => 'required|in:available,occupied,reserved',
        'note' => 'nullable|string',
    ]);

    Table::create([
        'restaurant_id' => $restaurantId,
        'title' => $request->title,
        'type' => $request->type,
        'seats' => $request->seats,
        'status' => $request->status,
        'note' => $request->note,
    ]);

    return redirect()->back()->with('success', 'Thêm bàn thành công!');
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
        //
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
public function destroy($id)
{
    $table = Table::findOrFail($id);
    $table->delete();

    return redirect()->back()->with('success', 'Xóa bàn thành công!');
}
}
