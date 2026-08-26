<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'employee_code', 'designation', 'qualification', 'joining_date'])]
class Teacher extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function departmentAssignments()
    {
        return $this->hasMany(TeacherDepartmentAssignment::class);
    }

    public function currentDepartment()
    {
        return $this->hasOne(TeacherDepartmentAssignment::class)->where('is_current', true);
    }

    public function sectionSubjects()
    {
        return $this->hasMany(SectionSubject::class);
    }

    public function hodOfDepartment()
    {
        return $this->hasOne(Department::class, 'hod_id');
    }
}
