<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentGrade extends Model
{
    protected $fillable = ['student_semester_id', 'subject_id', 'nilai'];

    protected $casts = ['nilai' => 'float'];

    public function semester()
    {
        return $this->belongsTo(StudentSemester::class, 'student_semester_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}
