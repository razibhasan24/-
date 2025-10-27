<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Block extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'total_plots',
    ];

    // 🔗 One Block has Many Plots
    public function plots()
    {
        return $this->hasMany(Plot::class);
    }
}
