<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'plot_id',
        'customer_name',
        'phone',
        'email',
        'amount',
        'paid',
        'installments',
        'status',
        'booking_date',
    ];

    // 🔗 Booking belongs to a Plot
    public function plot()
    {
        return $this->belongsTo(Plot::class);
    }

    // 🔗 Booking has many Payments
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
