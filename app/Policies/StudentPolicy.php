<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Student;

class StudentPolicy
{
public function viewResults(User $user, Student $student)
    {
        if ($user->isParent()) {
            return $user->parent->students->contains($student->id);
        }
        
        return $user->id === $student->user_id || $user->isAdmin();
    }
    
    public function viewFees(User $user, Student $student)
    {
        return $this->viewResults($user, $student);
    }
    
    public function viewAttendance(User $user, Student $student)
    {
        return $this->viewResults($user, $student);
    }
}
