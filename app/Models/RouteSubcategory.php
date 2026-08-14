<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RouteSubcategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'route_id',
        'name',
        'code',
        'driver_id',
        'order_index',
    ];

    public function route()
    {
        return $this->belongsTo(Route::class, 'route_id');
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function clients()
    {
        return $this->hasMany(Client::class, 'subcategory_id');
    }
}
