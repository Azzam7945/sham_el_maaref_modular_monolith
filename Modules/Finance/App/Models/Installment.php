<?php

namespace Modules\Finance\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Finance\Database\factories\InstallmentFactory;

class Installment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */


    protected $fillable = [
        'installment_plan_id',
        'title',
        'amount',
        'due_date',
    ];

    protected $casts = [
        'due_date' => 'date',
        ];

    public function installmentPlan()
    {
        return $this->belongsTo(InstallmentPlan::class);
    }

    public function studentInvoices()
    {
        return $this->hasMany(StudentInvoice::class);
    }

    protected static function newFactory(): InstallmentFactory
    {
        //return InstallmentFactory::new();
    }
}
