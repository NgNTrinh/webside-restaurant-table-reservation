<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Reservation;
use App\Models\Restaurant;
use App\Models\ReservationItem;
use App\Models\Table;
use App\Models\Menu;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
public function index()
{
    $user = auth()->user();

    // Kiểm tra nếu user không có role
    if (!$user || !$user->role) {
        abort(403, 'Tài khoản của bạn chưa được phân quyền. Vui lòng liên hệ quản trị viên.');
    }

    $query = Reservation::with(['restaurant', 'tables']);

    if ($user->role === 'customer') {
        // Nếu bạn không muốn khách hàng xem danh sách đơn hàng, có thể abort hoặc trả trang rỗng
        abort(403, 'Khách hàng không được xem danh sách đơn hàng');
        // Hoặc thay bằng:
        // $query->where('user_id', $user->id);
    } elseif ($user->role === 'restaurant') {
        // Lấy id các nhà hàng mà user quản lý (quan hệ restaurants)
        $restaurantIds = $user->restaurants()->pluck('id');
        $query->whereIn('restaurant_id', $restaurantIds);
    }
    // Admin xem tất cả đơn hàng nên không cần filter thêm

    $reservations = $query->latest()->paginate(10);

    return view('admin.reservations.index', compact('reservations'));
}


    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Bạn cần đăng nhập để đặt bàn.');
        }

        $user = auth()->user();
        
        // Kiểm tra role - không cho restaurant đặt bàn
        if ($user->role === 'restaurant') {
            return redirect()->back()->with('error', 'Tài khoản nhà hàng không thể đặt bàn. Vui lòng sử dụng tài khoản khách hàng.');
        }

        // Chỉ cho phép admin và customer
        if (!in_array($user->role, ['admin', 'customer'])) {
            return redirect()->back()->with('error', 'Bạn không có quyền đặt bàn.');
        }

        $validated = $request->validate([
            'restaurant_id' => 'required|exists:restaurants,id',
            'guest_count' => 'required|integer|min:1',
            'reservation_date' => 'required|date',
            'reservation_time' => ['required', 'regex:/^([0-1]\d|2[0-3]):([0-5]\d)(:([0-5]\d))?$/' ],
            'fullname' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'note' => 'nullable|string',
            'menus' => 'nullable|array',
            'table_ids' => 'required|array|min:1',
        ], [
            'table_ids.required' => 'Vui lòng chọn ít nhất một bàn.',
            'table_ids.min' => 'Vui lòng chọn ít nhất một bàn.',
            'restaurant_id.required' => 'Thông tin nhà hàng không hợp lệ.',
            'guest_count.required' => 'Vui lòng nhập số lượng khách.',
            'guest_count.min' => 'Số lượng khách phải lớn hơn 0.',
            'fullname.required' => 'Vui lòng nhập họ tên.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không hợp lệ.',
            'phone.required' => 'Vui lòng nhập số điện thoại.',
            'reservation_date.required' => 'Vui lòng chọn ngày đặt bàn.',
            'reservation_date.date' => 'Ngày đặt không hợp lệ.',
            'reservation_time.required' => 'Vui lòng chọn giờ đặt bàn.',
        ]);

        // Validate table availability with 4-hour rule
        $unavailableTables = $this->checkTableAvailability(
            $validated['restaurant_id'],
            $validated['reservation_date'],
            $validated['reservation_time'],
            $validated['table_ids']
        );

        if (!empty($unavailableTables)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Một số bàn đã được đặt trong vòng 4 giờ trước hoặc sau thời điểm bạn chọn. Vui lòng chọn bàn khác hoặc thay đổi thời gian.');
        }

        DB::beginTransaction();

        try {
            $menus = $request->input('menus', []);
            $totalPrice = 0;

            foreach ($menus as $menuId => $quantity) {
                $menu = Menu::find($menuId);
                if ($menu && (int)$quantity > 0) {
                    $totalPrice += $menu->price * $quantity;
                }
            }

            $reservation = Reservation::create([
                'restaurant_id' => $validated['restaurant_id'],
                'reservation_date' => $validated['reservation_date'],
                'reservation_time' => $validated['reservation_time'],
                'guest_count' => $validated['guest_count'],
                'fullname' => $validated['fullname'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'note' => $validated['note'] ?? '',
                'total_price' => $totalPrice,
                'user_id' => auth()->id(),
                'status' => 'Chờ xác nhận',
            ]);

            // Gắn bàn và cập nhật trạng thái
            $reservation->tables()->attach($validated['table_ids']);

            foreach ($validated['table_ids'] as $tableId) {
                Table::where('id', $tableId)->update(['status' => 'reserved']);
            }

            // Lưu món ăn
            foreach ($menus as $menuId => $quantity) {
                if ((int)$quantity > 0) {
                    ReservationItem::create([
                        'reservation_id' => $reservation->id,
                        'menu_id' => $menuId,
                        'quantity' => $quantity,
                    ]);
                }
            }

            DB::commit();
            return redirect()->back()->with('success', 'Đặt bàn thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            // Log lỗi chi tiết để debug
            \Log::error('Lỗi đặt bàn: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);
            return redirect()->back()
                ->withInput()
                ->with('error', 'Đã xảy ra lỗi khi đặt bàn: ' . $e->getMessage());
        }
    }

    /**
     * Check if tables are available based on 4-hour rule
     * Returns array of unavailable table IDs
     */
    private function checkTableAvailability($restaurantId, $date, $time, $tableIds)
    {
        $unavailableTables = [];

        // Get reservations for the same date only
        $reservations = Reservation::where('restaurant_id', $restaurantId)
            ->where('reservation_date', $date)
            ->with('tables')
            ->get();

        foreach ($tableIds as $tableId) {
            // Check if table has any reservation on the same date
            foreach ($reservations as $reservation) {
                $reservedTableIds = $reservation->tables->pluck('id')->toArray();
                
                if (in_array($tableId, $reservedTableIds)) {
                    // Parse time strings to DateTime objects for accurate calculation
                    $selectedDateTime = \Illuminate\Support\Carbon::createFromFormat('Y-m-d H:i', $date . ' ' . $time);
                    $reservedDateTime = \Illuminate\Support\Carbon::createFromFormat('Y-m-d H:i:s', $date . ' ' . $reservation->reservation_time);
                    
                    // Calculate absolute time difference in hours
                    $timeDiff = abs($selectedDateTime->diffInHours($reservedDateTime));

                    // If time difference is less than 4 hours, table is not available
                    if ($timeDiff < 4) {
                        $unavailableTables[] = $tableId;
                        break;
                    }
                }
            }
        }

        return array_unique($unavailableTables);
    }

    /**
     * Hiển thị danh sách đơn hàng của customer
     */
    public function myReservations()
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Bạn cần đăng nhập để xem đơn hàng.');
        }

        $user = auth()->user();
        
        // Chỉ cho phép customer xem đơn hàng của mình
        if ($user->role !== 'customer') {
            return redirect()->route('reservations.index');
        }

        $reservations = Reservation::where('user_id', $user->id)
            ->with(['restaurant', 'tables', 'items.menu'])
            ->orderBy('reservation_date', 'DESC')
            ->orderBy('reservation_time', 'DESC')
            ->paginate(10);

        return view('pages.my-reservations', compact('reservations'));
    }

    /**
     * Hiển thị chi tiết đơn hàng cho customer (frontend)
     */
    public function showMyReservation(string $id)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Bạn cần đăng nhập để xem đơn hàng.');
        }

        $user = auth()->user();
        $reservation = Reservation::with(['tables', 'restaurant', 'items.menu'])->findOrFail($id);
        
        // Kiểm tra quyền truy cập - chỉ customer mới được xem và chỉ đơn hàng của mình
        if ($user->role !== 'customer' || $reservation->user_id !== $user->id) {
            abort(403, 'Bạn không có quyền xem đơn hàng này.');
        }
        
        return view('pages.reservation-detail', compact('reservation'));
    }

    public function show(string $id)
    {
        $reservation = Reservation::with(['tables', 'restaurant', 'items.menu'])->findOrFail($id);
        
        // Kiểm tra quyền truy cập
        $user = auth()->user();
        if ($user->role === 'customer' && $reservation->user_id !== $user->id) {
            abort(403, 'Bạn không có quyền xem đơn hàng này.');
        }
        
        return view('admin.reservations.show', compact('reservation'));
    }

    public function edit(string $id)
    {
        $reservation = Reservation::with('items')->findOrFail($id);
        $tables = Table::where('restaurant_id', $reservation->restaurant_id)->get();
        $menus = Menu::where('restaurant_id', $reservation->restaurant_id)->get();

        return view('admin.reservations.edit', compact('reservation', 'tables', 'menus'));
    }

public function update(Request $request, string $id)
{
    $reservation = Reservation::with('tables')->findOrFail($id);

    $validated = $request->validate([
    'guest_count' => 'required|integer|min:1',
    'reservation_date' => 'required|date',
    'reservation_time' => ['required', 'regex:/^([0-1]\d|2[0-3]):([0-5]\d)(:([0-5]\d))?$/' ],
    'table_ids' => 'required|array',
        'fullname' => 'required|string|max:255',
        'email' => 'required|email',
        'phone' => 'required|string|max:20',
        'note' => 'nullable|string',
        'menus' => 'nullable|array',
    ]);

    DB::beginTransaction();

    try {
        $menus = $request->input('menus', []);
        $totalPrice = 0;

        foreach ($menus as $menuId => $quantity) {
            $menu = Menu::find($menuId);
            if ($menu && (int)$quantity > 0) {
                $totalPrice += $menu->price * $quantity;
            }
        }

        // Cập nhật đặt bàn với total_price
        $reservation->update([
            'guest_count' => $validated['guest_count'],
            'reservation_date' => $validated['reservation_date'],
            'reservation_time' => $validated['reservation_time'],
            'fullname' => $validated['fullname'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'note' => $validated['note'] ?? '',
            'total_price' => $totalPrice,
        ]);

        // Gỡ liên kết bàn cũ & cập nhật trạng thái
        foreach ($reservation->tables as $oldTable) {
            $oldTable->update(['status' => 'available']);
        }
        $reservation->tables()->detach();

        // Gắn bàn mới & cập nhật trạng thái
        $reservation->tables()->attach($validated['table_ids']);
        foreach ($validated['table_ids'] as $tableId) {
            Table::where('id', $tableId)->update(['status' => 'reserved']);
        }

        // Cập nhật món ăn
        $reservation->items()->delete();

        foreach ($menus as $menuId => $quantity) {
            if ((int)$quantity > 0) {
                ReservationItem::create([
                    'reservation_id' => $reservation->id,
                    'menu_id' => $menuId,
                    'quantity' => $quantity,
                ]);
            }
        }

        DB::commit();
        return redirect()->route('reservations.show', $reservation->id)->with('success', 'Cập nhật đặt bàn thành công!');
    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()->with('error', 'Đã xảy ra lỗi khi cập nhật.');
    }
}


    public function destroy(string $id)
    {
        $reservation = Reservation::with('tables')->findOrFail($id);

        DB::beginTransaction();

        try {
            foreach ($reservation->tables as $table) {
                $table->update(['status' => 'available']);
            }

            $reservation->tables()->detach();
            $reservation->items()->delete();
            $reservation->delete();

            DB::commit();
            return redirect()->route('reservations.index')->with('success', 'Xóa đặt bàn thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Đã xảy ra lỗi khi xóa.');
        }
    }

    /**
     * Cập nhật trạng thái đơn hàng
     * Chỉ admin và restaurant (chủ nhà hàng) mới có quyền cập nhật
     */
    public function updateStatus(Request $request, string $id)
    {
        $reservation = Reservation::with('restaurant')->findOrFail($id);
        $user = auth()->user();

        // Kiểm tra quyền: chỉ admin và restaurant (chủ nhà hàng) mới được cập nhật
        if ($user->role === 'customer') {
            abort(403, 'Bạn không có quyền cập nhật trạng thái đơn hàng.');
        }

        if ($user->role === 'restaurant') {
            // Restaurant chỉ có thể cập nhật đơn hàng của nhà hàng mình
            $restaurantIds = $user->restaurants()->pluck('id');
            if (!$restaurantIds->contains($reservation->restaurant_id)) {
                abort(403, 'Bạn không có quyền cập nhật đơn hàng này.');
            }
        }

        $validated = $request->validate([
            'status' => 'required|in:Chờ xác nhận,Đã xác nhận,Hoàn thành',
        ], [
            'status.required' => 'Vui lòng chọn trạng thái.',
            'status.in' => 'Trạng thái không hợp lệ.',
        ]);

        $reservation->update([
            'status' => $validated['status'],
        ]);

        return redirect()->back()->with('success', 'Cập nhật trạng thái đơn hàng thành công!');
    }

}
