<?php

namespace Modules\Users\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Users\Database\factories\DepartmentFactory;

class Department extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['name'];


    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
    protected static function newFactory(): DepartmentFactory
    {
        //return DepartmentFactory::new();
    }
}
