<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimetableSlot extends Model
{
    public function sectionSubject()
    {
        return $this->belongsTo(SectionSubject::class);
    }
}
