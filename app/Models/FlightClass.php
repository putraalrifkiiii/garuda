<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FlightClass extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'flight_id',
        'class_type',
        'price',
        'total_seats',
    ];

    public function transactions()
    {
    return $this->hasMany(Transaction::class);
    }

    public function flights()
    {
        return $this->belongsTo(Flight::class);
    }

    public function facilities()
    {
    return $this->belongsToMany(
        Facility::class,
        'flight_class_facilities',
        'facility_id',
        'flight_class_id',
    );
    }
}