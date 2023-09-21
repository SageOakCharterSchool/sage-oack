<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StarFallReading extends Model
{
    use HasFactory;
    protected $table = "star_fall_readings";
    protected $fillable = [
        'created_by', //created_by
        'student_id', //student_id
        'teacher_id', //teacher_id
        'cycle_id', //student_id
        'column_a', //Student
        'column_b', //COLUMN_B
        'column_c', //COLUMN_C
        'column_d', //COLUMN_D
        'column_e', //COLUMN_E
        'column_f', //COLUMN_F
        'column_g', //COLUMN_G
        'column_h', //COLUMN_H
        'column_i', //COLUMN_I
        'column_j', //Benchmark Category
        'column_k', //COLUMN_K
        'column_l', //COLUMN_L
        'column_m', //COLUMN_M
        'column_n', //COLUMN_N
        'column_o', //COLUMN_O
        'column_p', //COLUMN_P
        'column_q', //COLUMN_Q
        'column_r', //COLUMN_R
        'column_s', //COLUMN_S
        'column_t', //COLUMN_T
        'column_u', //COLUMN_U
        'column_v', //COLUMN_V
        'column_w', //COLUMN_W
        'column_x', //COLUMN_X
        'column_y', //COLUMN_Y
        'column_z', //COLUMN_Z
        'column_aa', //COLUMN_AA
        'column_ab', //COLUMN_AB
        'column_ac', //COLUMN_AC
        'column_ad', //COLUMN_AD
        'column_ae', //Student ID

    ];

    public static function getTableName()
    {
        return (new self())->getTable();
    }



    protected function removeRecordsOnCurrentCycle($cycle) {
        $this->where('cycle_id',$cycle->id)->delete();
    }

    protected function getAllRecordsOnCycle($cycle) {
        $rows = $this->where('cycle_id',$cycle->id)->get();
        if ($rows->isNotEmpty()) {
            return $rows;
        }
        return false;
    }

    protected function getAllRecordsByStudentIDOnCycle($cycle,$studentID) {
        $rows = $this->where('cycle_id',$cycle->id)
                    ->where('student_id',$studentID)->get();
        if ($rows->isNotEmpty()) {
            return $rows;
        }
        return false;
    }
    protected function UpdateTeacherIdToItsStudents($teacherId,$studentID,$cycle) {
        $this->where('cycle_id',$cycle->id)
                ->where('student_id',$studentID)
                ->whereNull('teacher_id')
                ->update([
                    'teacher_id' => $teacherId
                ]);
    }
    public function teacherStudent(Cycle $cycle) {

        $tmp = $this->belongsTo(TeacherStudent::class,'teacher_id','teacher_id');
        return $tmp->where("cycle_id",$cycle->id)->first();
    }

    public function studentList(Cycle $cycle) {

        $tmp = $this->belongsTo(StudentList::class,'student_id','student_id');
        return $tmp->where("cycle_id",$cycle->id)->first();
    }
}
