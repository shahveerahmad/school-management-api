<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssessmentType extends Model
{
    public function assessments()
    {
        return $this->hasMany(Assessment::class);
    }
}
