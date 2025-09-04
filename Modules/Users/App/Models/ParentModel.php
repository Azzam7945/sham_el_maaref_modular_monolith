<?php

namespace Modules\Users\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Communication\App\Models\AppointmentReservation;
use Modules\Users\Database\factories\ParentFactory;

class ParentModel extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'parents';

    protected $fillable = ['user_id'];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // public function parent()
    // {
    //     return $this->hasOne(ParentModel::class);
    // }
    public function students()
    {
        return $this->hasMany(Student::class, 'parent_id');
    }



    protected static function newFactory(): ParentFactory
    {
        //return ParentFactory::new();
    }
}
