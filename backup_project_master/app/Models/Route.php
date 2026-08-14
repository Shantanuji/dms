<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    use HasFactory;

    protected $fillable = [
        'route_code',
        'name',
        'category',
        'driver_id',
        'status',
        'notes',
    ];

    public function subcategories()
    {
        return $this->hasMany(RouteSubcategory::class, 'route_id')->orderBy('order_index');
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function clients()
    {
        return $this->hasMany(Client::class, 'area_route_id');
    }
}
