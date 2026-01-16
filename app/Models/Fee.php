<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fee extends Model
{
    protected $fillable = ['student_id', 'term_id', 'fee_type', 'amount', 'amount_paid', 'status', 'due_date', 'description'];

    protected $casts = [
        'amount' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'due_date' => 'date',
    ];

    protected static function booted()
    {
        static::saving(function ($fee) {
            if ($fee->amount_paid >= $fee->amount) {
                $fee->status = 'paid';
            } elseif ($fee->amount_paid > 0) {
                $fee->status = 'partial';
            } else {
                $fee->status = 'pending';
            }
        });
    }

    public function student() { return $this->belongsTo(Student::class); }
    public function term() { return $this->belongsTo(Term::class); }
    public function payments() { return $this->hasMany(FeePayment::class); }

    public function getBalanceAttribute()
    {
        return $this->amount - $this->amount_paid;
    }
}
