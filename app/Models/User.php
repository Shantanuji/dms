<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Carbon\Carbon;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'mobile',
        'role',
        'status',
        'duty_status',
        'duty_started_at',
        'client_id',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'duty_started_at' => 'datetime',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function userNotifications()
    {
        return $this->hasMany(NotificationModel::class, 'user_id');
    }

    public function isSuperAdmin()
    {
        return $this->role === 'super_admin';
    }

    public function isDeliveryPartner()
    {
        return $this->role === 'delivery_partner';
    }

    public function isClient()
    {
        return $this->role === 'client';
    }

    public function getActiveDutyDurationAttribute()
    {
        if ($this->duty_status !== 'on_duty' || !$this->duty_started_at) {
            return '00h 00m';
        }
        
        $minutes = Carbon::now()->diffInMinutes($this->duty_started_at);
        $hours = floor($minutes / 60);
        $remainingMin = $minutes % 60;

        return sprintf('%02dh %02dm', $hours, $remainingMin);
    }
}
