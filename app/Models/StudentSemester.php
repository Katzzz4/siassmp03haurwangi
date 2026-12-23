<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentSemester extends Model
{
    protected $fillable = ['student_id', 'semester', 'kelas', 'tahun_ajaran', 'catatan'];

    protected $casts = ['semester' => 'integer'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function grades()
    {
        return $this->hasMany(StudentGrade::class);
    }
}
