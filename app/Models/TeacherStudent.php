<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeacherStudent extends Model
{
    use HasFactory;

    protected $table = "teacher_students";
    protected $fillable = [
        'cycle_id',
        'teacher_id',
        'email',
        'name',
        'students_list',
        'created_by',
    ];

    protected function getIdFromEmail() {
        $email = \Auth::user()->email;
        $teacherStudent = $this->where("email",$email)->first();
        if ($teacherStudent) {
            return $teacherStudent->teacher_id;
        }
        return false;
    }

}
