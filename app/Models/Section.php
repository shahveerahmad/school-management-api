<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['academic_session_id', 'name', 'room'])]
class Section extends Model
{
    public function academicSession()
    {
        return $this->belongsTo(AcademicSession::class);
    }

    public function enrollments()
    {
        return $this->hasMany(StudentEnrollment::class);
    }

    public function sectionSubjects()
    {
        return $this->hasMany(SectionSubject::class);
    }
}
