<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolRegistration extends Model
{
    protected $fillable = [
        'school_name', 'email', 'phone', 'admin_name', 'admin_email',
        'admin_password_hash', 'subscription_plan', 'payment_status',
        'payment_reference', 'amount_paid', 'status', 'expires_at'
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];
}
