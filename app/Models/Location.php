<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = ['name', 'latitude', 'longitude', 'radius_meters', 'is_active'];

    public function employees()
    {
        return $this->belongsToMany(User::class, 'employee_locations');
    }
}