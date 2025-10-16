<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = ['department_id', 'name', 'salary', 'vehicle_id'];

    public function employees()
{
    return $this->hasMany(Employee::class);
}

}
