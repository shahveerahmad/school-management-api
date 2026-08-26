<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['department_id', 'name', 'code', 'has_lab', 'credit_hours'])]
class Subject extends Model
{
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function sectionSubjects()
    {
        return $this->hasMany(SectionSubject::class);
    }
}
