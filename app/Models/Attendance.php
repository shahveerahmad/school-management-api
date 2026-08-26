<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    public function sectionSubject()
    {
        return $this->belongsTo(SectionSubject::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function markedBy()
    {
        return $this->belongsTo(Teacher::class, 'marked_by');
    }
}
