<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assessment extends Model
{
    public function sectionSubject()
    {
        return $this->belongsTo(SectionSubject::class);
    }

    public function assessmentType()
    {
        return $this->belongsTo(AssessmentType::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(Teacher::class, 'created_by');
    }

    public function submissions()
    {
        return $this->hasMany(AssessmentSubmission::class);
    }

    public function marks()
    {
        return $this->hasMany(Mark::class);
    }
}
