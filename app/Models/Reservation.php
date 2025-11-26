<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;
    protected $fillable = [
        'restaurant_id', 'reservation_date', 'reservation_time', 'guest_count', 'fullname', 'email', 'phone', 'note', 'total_price', 'user_id', 'status'
    ];
    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function tables()
    {
        return $this->belongsToMany(Table::class, 'reservation_table');
    }
        public function table()
    {
        return $this->belongsTo(Table::class);
    }

    public function reservationItems()
    {
        return $this->hasMany(ReservationItem::class);
    }

    public function items()
{
    return $this->hasMany(ReservationItem::class);
}
}
