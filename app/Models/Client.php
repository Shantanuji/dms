<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'mobile',
        'email',
        'delivery_address',
        'billing_address',
        'area_route_id',
        'subcategory_id',
        'client_username',
        'outstanding_balance',
        'status',
    ];

    public function route()
    {
        return $this->belongsTo(Route::class, 'area_route_id');
    }

    public function subcategory()
    {
        return $this->belongsTo(RouteSubcategory::class, 'subcategory_id');
    }

    public function deliveries()
    {
        return $this->hasMany(Delivery::class, 'client_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'client_id');
    }

    public function user()
    {
        return $this->hasOne(User::class, 'client_id');
    }

    public function getOutstandingBalanceAttribute()
    {
        $totalDelivery = $this->deliveries()->where('status', '!=', 'not_delivered')->sum('total_amount');
        $totalPaid = $this->payments()->sum('amount_received');
        return max(0, $totalDelivery - $totalPaid);
    }
}
