<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\GlobalActions;
use App\Models\AttendanceEla;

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
        'student_id',
        'first_name',
        'last_name',
        'column_d',
        'column_e',
        'column_f',
        'column_g',
        'column_h',
        'column_i',
        'column_j',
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

    protected function removeRecordsOnCurrentCycle($cycle) {
        $this->where('cycle_id',$cycle->id)->delete();
    }

    protected function clearTeacherIdFromAllTables() {
        $cycle = Cycle::getCurrentCycle();
        if (!$cycle) {
            return;
        }
        $models = GlobalActions::getModelNames();
        // step 1: clear all the teacher Id in all tables
        //         due new upload of this file
        foreach ($models as $model) {
            $myModel = "\App\Models\\$model";
            $myModel::where('cycle_id',$cycle->id)
                ->update([
                    'teacher_id' => null
                ]);
        }
    }
    protected function reprocessTeacherStudentForAllTables() {
        $cycle = Cycle::getCurrentCycle();
        if (!$cycle) {
            return;
        }
        $this->clearTeacherIdFromAllTables();
        $models = GlobalActions::getModelNames();
        $teachersStudents = $this->get();

        foreach ($teachersStudents as $teacherStudent) {

            $studentID = $teacherStudent->student_id;

            foreach ($models as $model) {
                $myModel = "\App\Models\\$model";
                $myModel::UpdateTeacherIdToItsStudents($teacherStudent->teacher_id,$studentID,$cycle);
            }
        }

    }

    public function attendanceEla(Cycle $cycle=null) {
        $tmp = $this->hasMany(AttendanceEla::class,'teacher_id','teacher_id');
        if (!$cycle) {
            return $tmp;
        }
        return $tmp->where("cycle_id",$cycle->id)->get();
    }

    public function attendanceMath(Cycle $cycle=null) {

        $tmp = $this->hasMany(AttendanceMath::class,'teacher_id','teacher_id');
        if (!$cycle) {
            return $tmp;
        }
        return $tmp->where("cycle_id",$cycle->id)->get();
    }

    public function consolidated(Cycle $cycle=null) {

        $tmp = $this->hasMany(Consolidated::class,'teacher_id','teacher_id');
        if (!$cycle) {
            return $tmp;
        }
        return $tmp->where("cycle_id",$cycle->id)->get();
    }


    public function easyCBMFall(Cycle $cycle=null) {

        $tmp = $this->hasMany(EasyCBMFall::class,'teacher_id','teacher_id');
        if (!$cycle) {
            return $tmp;
        }
        return $tmp->where("cycle_id",$cycle->id)->get();
    }

    public function easyCBMProgMon(Cycle $cycle=null) {

        $tmp = $this->hasMany(EasyCBMProgMon::class,'teacher_id','teacher_id');
        if (!$cycle) {
            return $tmp;
        }
        return $tmp->where("cycle_id",$cycle->id)->get();
    }

    public function freckleMinutes(Cycle $cycle=null) {

        $tmp = $this->hasMany(FreckleMinutes::class,'teacher_id','teacher_id');
        if (!$cycle) {
            return $tmp;
        }
        return $tmp->where("cycle_id",$cycle->id)->get();
    }

    public function iReadyMathBOY(Cycle $cycle=null) {

        $tmp = $this->hasMany(IReadyMathBOY::class,'teacher_id','teacher_id');
        if (!$cycle) {
            return $tmp;
        }
        return $tmp->where("cycle_id",$cycle->id)->get();
    }

    public function iReadyMathEOY(Cycle $cycle=null) {

        $tmp = $this->hasMany(IReadyMathEOY::class,'teacher_id','teacher_id');
        if (!$cycle) {
            return $tmp;
        }
        return $tmp->where("cycle_id",$cycle->id)->get();
    }

    public function iReadyMathMidYear(Cycle $cycle=null) {

        $tmp = $this->hasMany(IReadyMathMidYear::class,'teacher_id','teacher_id');
        if (!$cycle) {
            return $tmp;
        }
        return $tmp->where("cycle_id",$cycle->id)->get();
    }

    public function iReadyMathMinutes(Cycle $cycle=null) {

        $tmp = $this->hasMany(IReadyMathMinutes::class,'teacher_id','teacher_id');
        if (!$cycle) {
            return $tmp;
        }
        return $tmp->where("cycle_id",$cycle->id)->get();
    }

    public function iReadyReadingBOY(Cycle $cycle=null) {

        $tmp = $this->hasMany(IReadyReadingBOY::class,'teacher_id','teacher_id');
        if (!$cycle) {
            return $tmp;
        }
        return $tmp->where("cycle_id",$cycle->id)->get();
    }

    public function iReadyReadingEOY(Cycle $cycle=null) {

        $tmp = $this->hasMany(IReadyReadingEOY::class,'teacher_id','teacher_id');
        if (!$cycle) {
            return $tmp;
        }
        return $tmp->where("cycle_id",$cycle->id)->get();
    }

    public function iReadyReadingMidYear(Cycle $cycle=null) {

        $tmp = $this->hasMany(IReadyReadingMidYear::class,'teacher_id','teacher_id');
        if (!$cycle) {
            return $tmp;
        }
        return $tmp->where("cycle_id",$cycle->id)->get();
    }

    public function iReadyReadingMinutes(Cycle $cycle=null) {

        $tmp = $this->hasMany(IReadyReadingMinutes::class,'teacher_id','teacher_id');
        if (!$cycle) {
            return $tmp;
        }
        return $tmp->where("cycle_id",$cycle->id)->get();
    }

    public function math180Minutes(Cycle $cycle=null) {

        $tmp = $this->hasMany(Math180Minutes::class,'teacher_id','teacher_id');
        if (!$cycle) {
            return $tmp;
        }
        return $tmp->where("cycle_id",$cycle->id)->get();
    }

    public function mathList(Cycle $cycle=null) {

        $tmp = $this->hasMany(MathList::class,'teacher_id','teacher_id');
        if (!$cycle) {
            return $tmp;
        }
        return $tmp->where("cycle_id",$cycle->id)->get();
    }

    public function read180Minutes(Cycle $cycle=null) {

        $tmp = $this->hasMany(Read180Minutes::class,'teacher_id','teacher_id');
        if (!$cycle) {
            return $tmp;
        }
        return $tmp->where("cycle_id",$cycle->id)->get();
    }


    public function starEOYMath(Cycle $cycle=null) {

        $tmp = $this->hasMany(StarEOYMath::class,'teacher_id','teacher_id');
        if (!$cycle) {
            return $tmp;
        }
        return $tmp->where("cycle_id",$cycle->id)->get();
    }

    public function starEOYReading(Cycle $cycle=null) {

        $tmp = $this->hasMany(StarEOYReading::class,'teacher_id','teacher_id');
        if (!$cycle) {
            return $tmp;
        }
        return $tmp->where("cycle_id",$cycle->id)->get();
    }

    public function starFallMath(Cycle $cycle=null) {

        $tmp = $this->hasMany(StarFallMath::class,'teacher_id','teacher_id');
        if (!$cycle) {
            return $tmp;
        }
        return $tmp->where("cycle_id",$cycle->id)->get();
    }

    public function starFallReading(Cycle $cycle=null) {

        $tmp = $this->hasMany(StarFallReading::class,'teacher_id','teacher_id');
        if (!$cycle) {
            return $tmp;
        }
        return $tmp->where("cycle_id",$cycle->id)->get();
    }

    public function starMidYearMath(Cycle $cycle=null) {

        $tmp = $this->hasMany(StarMidYearMath::class,'teacher_id','teacher_id');
        if (!$cycle) {
            return $tmp;
        }
        return $tmp->where("cycle_id",$cycle->id)->get();
    }

    public function starMidYearReading(Cycle $cycle=null) {

        $tmp = $this->hasMany(StarMidYearReading::class,'teacher_id','teacher_id');
        if (!$cycle) {
            return $tmp;
        }
        return $tmp->where("cycle_id",$cycle->id)->get();
    }

    public function studentList(Cycle $cycle=null) {

        $tmp = $this->hasMany(StudentList::class,'teacher_id','teacher_id');
        if (!$cycle) {
            return $tmp;
        }
        return $tmp->where("cycle_id",$cycle->id)->get();
    }

    public function transMathMinutes(Cycle $cycle=null) {

        $tmp = $this->hasMany(TransMathMinutes::class,'teacher_id','teacher_id');
        if (!$cycle) {
            return $tmp;
        }
        return $tmp->where("cycle_id",$cycle->id)->get();
    }
    public function vMathMinutes(Cycle $cycle=null) {

        $tmp = $this->hasMany(VMathMinutes::class,'teacher_id','teacher_id');
        if (!$cycle) {
            return $tmp;
        }
        return $tmp->where("cycle_id",$cycle->id)->get();
    }





}
