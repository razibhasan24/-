<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plot extends Model
{
    use HasFactory;

    protected $fillable = [
        'block_id',
        'plot_number',
        'size',
        'price',
        'status',
    ];

    // 🔗 Plot belongs to a Block
    public function block()
    {
        return $this->belongsTo(Block::class);
    }

    // 🔗 One Plot can have many Bookings
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
