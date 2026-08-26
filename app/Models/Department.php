<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'code', 'hod_id'])]
class Department extends Model
{
    public function hod()
    {
        return $this->belongsTo(Teacher::class, 'hod_id');
    }

    public function subjects()
    {
        return $this->hasMany(Subject::class);
    }

    public function teacherAssignments()
    {
        return $this->hasMany(TeacherDepartmentAssignment::class);
    }

    public function currentTeachers()
    {
        return $this->hasManyThrough(
            Teacher::class,
            TeacherDepartmentAssignment::class,
            'department_id', // FK on teacher_department_assignments
            'id',            // FK on teachers
            'id',            // local key on departments
            'teacher_id'     // local key on teacher_department_assignments
        )->where('teacher_department_assignments.is_current', true);
    }
}
