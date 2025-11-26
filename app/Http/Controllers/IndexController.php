<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Restaurant;
use App\Models\Gallery;
use App\Models\Menu;
use App\Models\Table;
use App\Models\Reservation;
use App\Models\FoodCategory;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;


class IndexController extends Controller
{

public function index(Request $request)
{
    $category_parent = Category::where('category_parent', 0)->get();
    $category_subs = [];
    $category_sub_cate = Category::where('category_parent', '!=', 0)->get();
    foreach ($category_sub_cate as $value) {
        $category_subs[] = $value->id;
    }

    // Get all categories for filter
    $allCategories = Category::where('category_parent', '!=', 0)->orderBy('title', 'ASC')->get();
    
    // Get all food categories for filter
    $foodCategories = FoodCategory::orderBy('name', 'ASC')->get();

    // Tìm kiếm và lọc nhà hàng
    $query = Restaurant::with('category');
    
    // Tìm kiếm theo tên
    if ($request->filled('keyword')) {
        $query->where('title', 'LIKE', '%' . $request->keyword . '%');
    }
    
    // Lọc theo danh mục
    if ($request->filled('category_id')) {
        $query->where('category_id', $request->category_id);
    }
    
    // Lọc theo trạng thái
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }
    
    // Lọc theo địa chỉ
    if ($request->filled('address')) {
        $query->where('address', 'LIKE', '%' . $request->address . '%');
    }
    
    // Lọc theo danh mục món ăn
    if ($request->filled('food_category_id')) {
        $query->whereHas('menus', function($q) use ($request) {
            $q->where('food_category_id', $request->food_category_id);
        });
    }

    $restaurants = $query->orderBy('id', 'DESC')->get();

    return view('pages.home', compact('category_parent', 'restaurants', 'allCategories', 'foodCategories'));
}


    public function restaurant ($slug, Request $request){
        $category = Category::where('slug', $slug)->first();
        
        // Get all food categories for filter
        $foodCategories = FoodCategory::orderBy('name', 'ASC')->get();
        
        // Query với các bộ lọc
        $query = Restaurant::where('category_id', $category->id);
        
        // Lọc theo trạng thái
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Lọc theo địa chỉ
        if ($request->filled('address')) {
            $query->where('address', 'LIKE', '%' . $request->address . '%');
        }
        
        // Tìm kiếm theo tên
        if ($request->filled('keyword')) {
            $query->where('title', 'LIKE', '%' . $request->keyword . '%');
        }
        
        // Lọc theo danh mục món ăn
        if ($request->filled('food_category_id')) {
            $query->whereHas('menus', function($q) use ($request) {
                $q->where('food_category_id', $request->food_category_id);
            });
        }
        
        $restaurants = $query->orderBy('id','DESC')->get();
        
        return view('pages.restaurant', compact('restaurants','category', 'foodCategories'));
    }
public function details_restaurant ($slug){
    $restaurant = Restaurant::with('category')->where('slug', $slug)->first();

    $related_restaurant = Restaurant::where('category_id', $restaurant->category_id)
                                    ->whereNotIn('id', [$restaurant->id])
                                    ->get();

    $galleries = Gallery::where('restaurant_id', $restaurant->id)->get();
    $menus = Menu::with('foodCategory')->where('restaurant_id', $restaurant->id)->get();
    $tables = Table::where('restaurant_id', $restaurant->id)->get();
    
    // Get food categories for filtering
    $foodCategories = FoodCategory::whereHas('menus', function($query) use ($restaurant) {
        $query->where('restaurant_id', $restaurant->id);
    })->orderBy('name', 'ASC')->get();
    
    // Get reservations for tables to show booking info
    $tableReservations = [];
    $allReservations = Reservation::where('restaurant_id', $restaurant->id)
        ->where('reservation_date', '>=', date('Y-m-d'))
        ->with('tables')
        ->get();
    
    foreach ($tables as $table) {
        foreach ($allReservations as $reservation) {
            $reservedTableIds = $reservation->tables->pluck('id')->toArray();
            if (in_array($table->id, $reservedTableIds)) {
                $reservationDate = \Illuminate\Support\Carbon::parse($reservation->reservation_date);
                $tableReservations[$table->id] = [
                    'date' => $reservation->reservation_date,
                    'date_formatted' => $reservationDate->format('d/m/Y'),
                    'time' => substr($reservation->reservation_time, 0, 5),
                ];
                break; // Get first reservation for this table
            }
        }
    }
    
    $reservation = Reservation::where('restaurant_id', $restaurant->id)->latest()->first();

    // Get reviews with user info
    $reviews = Review::where('restaurant_id', $restaurant->id)
        ->with('user')
        ->orderBy('created_at', 'DESC')
        ->paginate(10);

    // Calculate average rating
    $averageRating = Review::where('restaurant_id', $restaurant->id)->avg('rating');
    $totalReviews = Review::where('restaurant_id', $restaurant->id)->count();

    // Check if current user can review (has completed reservation)
    $canReview = false;
    $userReview = null;
    if (Auth::check() && Auth::user()->role === 'customer') {
        $completedReservation = Reservation::where('restaurant_id', $restaurant->id)
            ->where('user_id', Auth::id())
            ->where('status', 'Hoàn thành')
            ->first();
        
        if ($completedReservation) {
            $canReview = true;
            $userReview = Review::where('restaurant_id', $restaurant->id)
                ->where('user_id', Auth::id())
                ->first();
        }
    }

    // Prepare timeslot availability for the view
    $slots = ['11:00','13:00','15:00','17:00','19:00','21:00'];
    $today = date('Y-m-d');
    $totalPool = Table::where('restaurant_id', $restaurant->id)->where('status', '!=', 'occupied')->count();
    $slotAvailability = [];
    foreach ($slots as $slot) {
        // Count reserved tables for this restaurant at this date/time
        $reservedCount = \DB::table('reservation_table')
            ->join('reservations', 'reservation_table.reservation_id', '=', 'reservations.id')
            ->where('reservations.restaurant_id', $restaurant->id)
            ->where('reservations.reservation_date', $today)
            ->where('reservations.reservation_time', $slot)
            ->count();

        $available = max(0, $totalPool - $reservedCount);
        $slotAvailability[$slot] = [
            'reserved' => $reservedCount,
            'available' => $available,
        ];
    }

    return view('pages.details_restaurant', compact(
        'restaurant', 
        'related_restaurant', 
        'galleries', 
        'menus', 
        'tables',
        'slots',
        'slotAvailability',
        'reservation',
        'tableReservations',
        'foodCategories',
        'reviews',
        'averageRating',
        'totalReviews',
        'canReview',
        'userReview'
    ));
}

    /**
     * Return timeslot availability for a given restaurant and date (AJAX)
     */
    public function timeslotAvailability($id, Request $request)
    {
        $restaurant = Restaurant::findOrFail($id);
        $date = $request->query('date', date('Y-m-d'));

        $slots = ['11:00','13:00','15:00','17:00','19:00','21:00'];
        $totalPool = Table::where('restaurant_id', $restaurant->id)->where('status', '!=', 'occupied')->count();
        $slotAvailability = [];
        foreach ($slots as $slot) {
            $reservedCount = \DB::table('reservation_table')
                ->join('reservations', 'reservation_table.reservation_id', '=', 'reservations.id')
                ->where('reservations.restaurant_id', $restaurant->id)
                ->where('reservations.reservation_date', $date)
                ->where('reservations.reservation_time', $slot)
                ->count();

            $available = max(0, $totalPool - $reservedCount);
            $slotAvailability[$slot] = [
                'reserved' => $reservedCount,
                'available' => $available,
            ];
        }

        $open = isset($restaurant->open_time) ? substr($restaurant->open_time, 0, 5) : null;
        $close = isset($restaurant->close_time) ? substr($restaurant->close_time, 0, 5) : null;

        return response()->json([
            'slots' => $slots,
            'availability' => $slotAvailability,
            'open' => $open,
            'close' => $close,
        ]);
    }

    /**
     * Get available tables for a restaurant based on date and time (with 4-hour rule)
     */
    public function getAvailableTables($id, Request $request)
    {
        $restaurant = Restaurant::findOrFail($id);
        $date = $request->query('date', date('Y-m-d'));
        $time = $request->query('time', date('H:i'));

        // Get all tables for this restaurant (excluding occupied)
        $allTables = Table::where('restaurant_id', $restaurant->id)
            ->where('status', '!=', 'occupied')
            ->get();

        // Get reservations for the same date only
        $reservations = Reservation::where('restaurant_id', $restaurant->id)
            ->where('reservation_date', $date)
            ->with('tables')
            ->get();

        $availableTables = [];
        $unavailableTables = [];

        foreach ($allTables as $table) {
            $isAvailable = true;
            $conflictReason = null;

            // Check if table has any reservation on the same date
            foreach ($reservations as $reservation) {
                $reservedTableIds = $reservation->tables->pluck('id')->toArray();
                
                if (in_array($table->id, $reservedTableIds)) {
                    // Parse time strings to DateTime objects for accurate calculation
                    $selectedDateTime = \Illuminate\Support\Carbon::createFromFormat('Y-m-d H:i', $date . ' ' . $time);
                    $reservedDateTime = \Illuminate\Support\Carbon::createFromFormat('Y-m-d H:i:s', $date . ' ' . $reservation->reservation_time);
                    
                    // Calculate absolute time difference in hours
                    $timeDiff = abs($selectedDateTime->diffInHours($reservedDateTime));

                    // If time difference is less than 4 hours, table is not available
                    if ($timeDiff < 4) {
                        $isAvailable = false;
                        $reservedTimeFormatted = substr($reservation->reservation_time, 0, 5); // Format as HH:MM
                        $conflictReason = "Đã có đặt lúc {$reservedTimeFormatted} (cách " . round($timeDiff, 1) . " giờ)";
                        break;
                    }
                }
            }

            if ($isAvailable) {
                $availableTables[] = [
                    'id' => $table->id,
                    'title' => $table->title,
                    'seats' => $table->seats,
                    'type' => $table->type ?? 'indoor',
                    'note' => $table->note ?? null,
                ];
            } else {
                // Get reservation details for this table
                $reservationInfo = null;
                foreach ($reservations as $reservation) {
                    $reservedTableIds = $reservation->tables->pluck('id')->toArray();
                    if (in_array($table->id, $reservedTableIds)) {
                        $selectedDateTime = \Illuminate\Support\Carbon::createFromFormat('Y-m-d H:i', $date . ' ' . $time);
                        $reservedDateTime = \Illuminate\Support\Carbon::createFromFormat('Y-m-d H:i:s', $date . ' ' . $reservation->reservation_time);
                        $timeDiff = abs($selectedDateTime->diffInHours($reservedDateTime));
                        
                        if ($timeDiff < 4) {
                            $reservationInfo = [
                                'date' => $reservation->reservation_date,
                                'time' => substr($reservation->reservation_time, 0, 5),
                                'time_diff' => round($timeDiff, 1),
                            ];
                            break;
                        }
                    }
                }
                
                $unavailableTables[] = [
                    'id' => $table->id,
                    'title' => $table->title,
                    'seats' => $table->seats,
                    'type' => $table->type ?? 'indoor',
                    'note' => $table->note ?? null,
                    'reason' => $conflictReason,
                    'reservation' => $reservationInfo,
                ];
            }
        }

        return response()->json([
            'available' => $availableTables,
            'unavailable' => $unavailableTables,
            'date' => $date,
            'time' => $time,
        ]);
    }
}
