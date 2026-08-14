<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    use HasFactory;

    protected $fillable = [
        'delivery_number',
        'client_id',
        'route_id',
        'delivery_date',
        'total_amount',
        'previous_due',
        'instructions',
        'status',
        'remarks',
        'photo_url',
        'signature_data',
        'workflow_combination',
        'otp_required',
        'otp_code',
        'challan_number',
        'is_temporary',
    ];

    protected $casts = [
        'otp_required' => 'boolean',
        'is_temporary' => 'boolean',
        'delivery_date' => 'date',
        'total_amount' => 'decimal:2',
        'previous_due' => 'decimal:2',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function route()
    {
        return $this->belongsTo(Route::class, 'route_id');
    }

    public function items()
    {
        return $this->hasMany(DeliveryItem::class, 'delivery_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'delivery_id');
    }
}
