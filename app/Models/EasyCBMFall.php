<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EasyCBMFall extends Model
{
    use HasFactory;

    protected $table = "easy_cbm_falls";
    protected $fillable = [
        'created_by', //created_by
        'student_id', //student_id
        'teacher_id', //teacher_id
        'cycle_id', //student_id
        'column_a', //last
        'column_b', //first
        'column_c', //student_id
        'column_d', //student_dob
        'column_e', //student_easycbmid
        'column_f', //student_gender
        'column_g', //student_grade
        'column_h', //student_sped
        'column_i', //student_ethnicity
        'column_j', //student_race
        'column_k', //student_ell
        'column_l', //student_active
        'column_m', //building_name
        'column_n', //district_data_1
        'column_o', //district_data_2
        'column_p', //district_data_3
        'column_q', //district_data_4
        'column_r', //district_data_5
        'column_s', //proficient_reading_score
        'column_t', //proficient_reading_percentile
        'column_u', //proficient_reading_accuracy
        'column_v', //Lexile Suggestion
        'column_w', //passage_reading_fluency_score
        'column_x', //passage_reading_fluency_percentile
        'column_y', //passage_reading_fluency_accuracy
        'column_z', //vocabulary_score
        'column_aa', //vocabulary_percentile
        'column_ab', //vocabulary_accuracy
        'column_ac', //basic_math_score
        'column_ad', //basic_math_percentile
        'column_ae', //basic_math_accuracy
        'column_af', //basic_math_sp_count
        'column_ag', //proficient_math_benchmark_score
        'column_ah', //proficient_math_benchmark_percentile
        'column_ai', //proficient_math_benchmark_accuracy
        'column_aj', //proficient_math_benchmark_sp_count
        'column_ak', //reading_risk
        'column_al', //math_risk
        'column_am', //date_of_assessment
        'column_an', //academic_year
        'column_ao', //season
        'column_ap', //rows_for_this_student

    ];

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
