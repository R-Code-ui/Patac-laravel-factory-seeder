<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = ['brand', 'price'];

    public function department()
{
    return $this->belongsTo(Department::class);
}

public function vehicle()
{
    return $this->belongsTo(Vehicle::class);
}

}
