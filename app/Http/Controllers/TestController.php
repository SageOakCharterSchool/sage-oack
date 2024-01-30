<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Mail;
use App\Mail\HelloEmail;
use App\Models\Attendance;
use App\Models\AttendanceEla;
use App\Models\GlobalActions;
use App\Models\TeacherStudent;
use App\Models\Cycle;
use App\Models\StudentList;
use Illuminate\Http\Request;
use App\Models\Consolidated;
use App\Models\FileUploads;

class TestController extends Controller
{
    public function __construct()
    {
        if (getenv("APP_ENV") != "local") {
            die("No soup for you...");
        }
    }

    public function testMe(Request $request) {

        if ($request->input('processMe') =="Y") {
            TeacherStudent::reprocessTeacherStudentForAllTables2();
        }
        return view("welcome-test");
        return false;

        $table = "student_lists";
        $fileToUploadInfo = FileUploads::returnLastUploadedFileInfo($table);
        dd($fileToUploadInfo);



        ///////////
        $modelInfo = (GlobalActions::getModelsExpectedFields());
        dd($modelInfo);
        dd(GlobalActions::getModelNames());
        set_time_limit(0);
        $cycle = Cycle::getCurrentCycle();
        if (!$cycle) {
            die("No cycle");
        }
        Consolidated::removeRecordsOnCurrentCycle($cycle); // remove all the records for that cycle
        TeacherStudent::reprocessTeacherStudentForAllTables();
        echo "done";
        return;
        exit;
        ////////////////////////////
        //dd(GlobalActions::getModelNames());
        $cycle = Cycle::getCurrentCycle();
        if (!$cycle) {
            die("No cycle");
        }
        $id = 1353;
        $consolidated = Consolidated::where('cycle_id',$cycle->id)
                        ->where('id',$id)
                        ->first();
        $rows = Consolidated::where('cycle_id',$cycle->id)
                            //->where('student_id',$consolidated->student_id)
                            ->orderBy('column_b','DESC')->get();
        foreach ($rows as $row) {
            //$result = FileUploads::generateReport($row->id);
            $tmps = StudentList::where("student_id",$consolidated->student_id)->with([
                "Attendance" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
                "AttendanceEla" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
                "AttendanceMath" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
                "Consolidated" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
                "EasyCBMFall" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
                "EasyCBMProgMon" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
                "FreckleMinutes" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
                "IReadyMathBOY" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
                "IReadyMathEOY" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
                "IReadyMathMidYear" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
                "IReadyMathMinutes" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
                "IReadyReadingBOY" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
                "IReadyReadingEOY" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
                "IReadyReadingMidYear" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
                "IReadyReadingMinutes" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
                "Math180Minutes" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
                "MathList" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
                "Read180Minutes" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
                "StarEOYMath" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
                "StarEOYReading" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
                "StarFallMath" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
                "StarFallReading" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
                "StarMidYearMath" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
                "StarMidYearReading" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
                "TransMathMinutes" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
                "VMathMinutes" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
            ])->get();
        }
        echo "done";
        return;

        $studentId = "4577965187";
        $cycle = Cycle::getCurrentCycle();
        if (!$cycle) {
            die("No cycle");
        }

        $tmps = StudentList::where("student_id",$studentId)->with([
            "Attendance" => function ($query) use($cycle) {
                $query->where("cycle_id",$cycle->id);
            },
            "AttendanceEla" => function ($query) use($cycle) {
                $query->where("cycle_id",$cycle->id);
            },
            "AttendanceMath" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
            "Consolidated" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
            "EasyCBMFall" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
            "EasyCBMProgMon" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
            "FreckleMinutes" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
            "IReadyMathBOY" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
            "IReadyMathEOY" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
            "IReadyMathMidYear" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
            "IReadyMathMinutes" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
            "IReadyReadingBOY" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
            "IReadyReadingEOY" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
            "IReadyReadingMidYear" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
            "IReadyReadingMinutes" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
            "Math180Minutes" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
            "MathList" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
            "Read180Minutes" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
            "StarEOYMath" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
            "StarEOYReading" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
            "StarFallMath" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
            "StarFallReading" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
            "StarMidYearMath" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
            "StarMidYearReading" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
            "TransMathMinutes" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
            "VMathMinutes" => function ($query) use($cycle) {
                    $query->where("cycle_id",$cycle->id);
                },
        ])->get();
        dd($tmps);
        foreach($tmps as $tmp) {

            //dd($tmp->easyCBMFall);
        }
        echo "done";
        return;
        ///////
        $studentId = "4577965187";
        $cycle = Cycle::getCurrentCycle();
        if (!$cycle) {
            die("No cycle");
        }
        $tmps = StudentList::where("student_id",$studentId)->first()->easyCBMFall($cycle)->first();
        foreach($tmps as $tmp) {
            echo "done";
            //var_dump($tmp);
        }
        return;

        /////////////////////////////
        $cycle = Cycle::getCurrentCycle();
        if (!$cycle) {
            die("No cycle");
        }
        $teacherStudent = TeacherStudent::find(6);
        $tmps = ($teacherStudent->attendanceEla($cycle));
        foreach($tmps as $tmp) {
            var_dump($tmp->id);
        }
        exit;
        $elas = AttendanceEla::find(16);
        $cycle = Cycle::getCurrentCycle();
        if (!$cycle) {
            die("No cycle");
        }
        dd($elas->teacherStudent($cycle));
        exit;
        dd(GlobalActions::getModelNames());
        exit;
        $teacherStudent = TeacherStudent::find(6);
        $elas = ($teacherStudent->attendanceEla);
        $maths = ($teacherStudent->attendanceMath);
        $tmps = ($teacherStudent->iReadyMathBOY);
        foreach($tmps as $tmp) {
            var_dump($tmp);
        }
        exit;


        TeacherStudent::clearTeacherIdFromAllTables();
        TeacherStudent::reprocessTeacherStudentForAllTables();

        exit;
        dd(\Auth::user()->getTeacherId);
        exit;
        $data = [
            'cycle_id' =>6,
            'teacher_id'=>15,
            'email' => 'jmancera@gmail.com',
            'name' => 'Javier Mancera',
            'students_list'=>'1234567890,1234567891',
            'created_by'=> '1',
        ];
        TeacherStudent::create($data);

    }
    public function sendEmail()
    {
        /**
         * Store a receiver email address to a variable.
         */


        $reveiverEmailAddress = "jmancera@gmail.com";

        Mail::to($reveiverEmailAddress)->send(new HelloEmail);


    }


}
