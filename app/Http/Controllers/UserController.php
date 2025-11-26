<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Hiển thị danh sách tất cả users
     * Chỉ admin mới có quyền truy cập
     */
    public function index()
    {
        $users = User::with('restaurants')
            ->orderBy('created_at', 'DESC')
            ->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Hiển thị chi tiết user
     */
    public function show(string $id)
    {
        $user = User::with('restaurants')->findOrFail($id);
        
        return view('admin.users.show', compact('user'));
    }

    /**
     * Cập nhật thông tin user
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($id)],
            'password' => 'nullable|string|min:8|confirmed',
        ], [
            'name.required' => 'Vui lòng nhập tên.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không hợp lệ.',
            'email.unique' => 'Email đã được sử dụng.',
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        // Chỉ cập nhật mật khẩu nếu có nhập
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('users.show', $user->id)
            ->with('success', 'Cập nhật thông tin tài khoản thành công!');
    }

    /**
     * Cập nhật quyền (role) của user
     * Chỉ admin mới có quyền cập nhật
     */
    public function updateRole(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        // Không cho phép thay đổi role của chính mình
        if ($user->id === auth()->id()) {
            return redirect()->back()
                ->with('error', 'Bạn không thể thay đổi quyền của chính mình.');
        }

        $validated = $request->validate([
            'role' => 'required|in:customer,restaurant,admin',
        ], [
            'role.required' => 'Vui lòng chọn quyền.',
            'role.in' => 'Quyền không hợp lệ.',
        ]);

        $user->role = $validated['role'];
        $user->save();

        return redirect()->back()
            ->with('success', 'Cập nhật quyền tài khoản thành công!');
    }

    /**
     * Xóa user
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        // Không cho phép xóa chính mình
        if ($user->id === auth()->id()) {
            return redirect()->back()
                ->with('error', 'Bạn không thể xóa chính mình.');
        }

        // Xóa các nhà hàng liên quan (nếu có)
        $user->restaurants()->delete();

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'Xóa tài khoản thành công!');
    }
}

