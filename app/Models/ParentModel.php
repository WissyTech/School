<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ParentModel extends Model
{
    use SoftDeletes;
    
    protected $table = 'parent_models';
    
    protected $fillable = ['user_id', 'occupation', 'relationship', 'date_of_birth', 'gender', 'address', 'national_id', 'is_active'];

    protected $casts = [
        'date_of_birth' => 'date',
        'is_active' => 'boolean',
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function students() { 
        return $this->belongsToMany(Student::class, 'parent_student');
    }
}
