<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'type',
        'details',
        'status',
    ];

    protected $casts = [
        'details' => 'json',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
}
