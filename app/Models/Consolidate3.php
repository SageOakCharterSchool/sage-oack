<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consolidate3 extends Model
{
    use HasFactory;

    protected $fillable = [
        'created_by', //created_by
        'teacher_id', //student id
        'student_id', //student id
        'cycle_id',
        'column_a', //id
        'column_b', //teacher_id
        'column_c', //cycle_id
        'column_d', //Student ID
        'column_e', //Student Last Name
        'column_f', //Student First Name
        'column_g', //Grade
        'column_h', //SIS
        'column_i', //Qualifying Subject 1
        'column_j', //Teacher Name
        'column_k', //Qualifying Subject 2
        'column_l', //INTERVENTION PROGRAM RECOMMENDED
        'column_m', //INTERVENTION PROGRAM RECOMMENDED
        'column_n', //INTERVENTION PROGRAM SELECTED
        'column_o', //INTERVENTION PROGRAM SELECTED
        'column_p', //IREADY POINTS MATH FALL
        'column_q', //IREADY RELATIVE PLACEMENT MATH FALL
        'column_r', //IREADY LEVEL MATH FALL
        'column_s', //IREADY POINTS READING FALL
        'column_t', //IREADY RELATIVE PLACEMENT READING FALL
        'column_u', //IREADY LEVEL READING FALL
        'column_v', //IREADY POINTS MATH MID YEAR
        'column_w', //IREADY RELATIVE PLACEMENT MATH MID YEAR
        'column_x', //IREADY LEVEL MATH MID YEAR
        'column_y', //IREADY POINTS READING MID YEAR
        'column_z', //IREADY RELATIVE PLACEMENT READING MID YEAR
        'column_aa', //IREADY LEVEL READING MID YEAR
        'column_ab', //IREADY POINTS MATH END OF YEAR
        'column_ac', //IREADY RELATIVE PLACEMENT MATH END OF YEAR
        'column_ad', //IREADY LEVEL MATH END OF YEAR
        'column_ae', //IREADY POINTS READING END OF YEAR
        'column_af', //IREADY RELATIVE PLACEMENT READING END OF YAER
        'column_ag', //IREADY LEVEL READING END OF YEAR
        'column_ah', //IREADY GROWTH POINTS MATH MID YEAR
        'column_ai', //IREADY LEVELS MATH GROWTH MID YEAR
        'column_aj', //IREADY GROWTH POINTS READING MID YEAR
        'column_ak', //IREADY LEVELS READING GROWTH MID YEAR
        'column_al', //IREADY GROWTH POINTS MATH END OF YEAR
        'column_am', //IREADY LEVELS MATH GROWTH END OF YEAR
        'column_an', //IREADY GROWTH POINTS READING END OF YEAR
        'column_ao', //IREADY LEVELS READING GROWTH END OF YEAR
        'column_ap', //FLUENCY Percentile
        'column_aq', //VOCAB Percentile
        'column_ar', //PROF Passage Reading
        'column_as', //letter name accuracy
        'column_at', //letter sound accuracy
        'column_au', //word accuracy
        'column_av', //phoneme accuracy
        'column_aw', //READING RISK
        'column_ax', //PROF MATH PERCENTILE
        'column_ay', //MATH RISK
        'column_az', //Progress Monitoring Test Given
        'column_ba', //Progress Monitoring Accuracy Percentile
        'column_bb', //STAR Assessment Math Fall
        'column_bc', //STAR Assessment Reading Fall
        'column_bd', //STAR Assessment Math Mid Year
        'column_be', //STAR Assessment Reading Mid Year
        'column_bf', //STAR Assessment Math End of Year
        'column_bg', //STAR Assessment Reading End of Year
        'column_bh', //STAR Assessment GROWTH Math Mid Year
        'column_bi', //STAR Assessment GROWTH Reading Mid Year
        'column_bj', //STAR Assessment GROWTH Math End of Year
        'column_bk', //STAR Assessment GROWTH Reading End of Year
        'column_bl', //Intervention class attendance
        'column_bm', //IREADY MINUTES MATH
        'column_bn', //IREADY MINUTES READING
        'column_bo', //FRECKLE MINUTES MATH
        'column_bp', //FRECKLE MINUTES READING
        'column_bq', //Read 180 Minutes
        'column_br', //Vmath Minutes
        'column_bs', //Math 180 Minutes
        'column_bt', //CLASS INFO
        'column_bu', //Notes
        'column_bv', //transmath minutes
        'column_bw', //SST
        'column_bx', //sped
        'column_by', //ELD
        'column_bz', //Options

    ];

    protected function getHeaders() {
        $headr['column_a'] = 'id';
        $headr['column_b'] = 'teacher_id';
        $headr['column_c'] = 'cycle_id';
        $headr['column_d'] = 'Student ID';
        $headr['column_e'] = 'Student Last Name';
        $headr['column_f'] = 'Student First Name';
        $headr['column_g'] = 'Grade';
        $headr['column_h'] = 'SIS';
        $headr['column_i'] = 'Qualifying Subject 1';
        $headr['column_j'] = 'Teacher Name';
        $headr['column_k'] = 'Qualifying Subject 2';
        $headr['column_l'] = 'INTERVENTION PROGRAM RECOMMENDED';
        $headr['column_m'] = 'INTERVENTION PROGRAM RECOMMENDED';
        $headr['column_n'] = 'INTERVENTION PROGRAM SELECTED';
        $headr['column_o'] = 'INTERVENTION PROGRAM SELECTED';
        $headr['column_p'] = 'IREADY POINTS MATH FALL';
        $headr['column_q'] = 'IREADY RELATIVE PLACEMENT MATH FALL';
        $headr['column_r'] = 'IREADY LEVEL MATH FALL';
        $headr['column_s'] = 'IREADY POINTS READING FALL';
        $headr['column_t'] = 'IREADY RELATIVE PLACEMENT READING FALL';
        $headr['column_u'] = 'IREADY LEVEL READING FALL';
        $headr['column_v'] = 'IREADY POINTS MATH MID YEAR';
        $headr['column_w'] = 'IREADY RELATIVE PLACEMENT MATH MID YEAR';
        $headr['column_x'] = 'IREADY LEVEL MATH MID YEAR';
        $headr['column_y'] = 'IREADY POINTS READING MID YEAR';
        $headr['column_z'] = 'IREADY RELATIVE PLACEMENT READING MID YEAR';
        $headr['column_aa'] = 'IREADY LEVEL READING MID YEAR';
        $headr['column_ab'] = 'IREADY POINTS MATH END OF YEAR';
        $headr['column_ac'] = 'IREADY RELATIVE PLACEMENT MATH END OF YEAR';
        $headr['column_ad'] = 'IREADY LEVEL MATH END OF YEAR';
        $headr['column_ae'] = 'IREADY POINTS READING END OF YEAR';
        $headr['column_af'] = 'IREADY RELATIVE PLACEMENT READING END OF YAER';
        $headr['column_ag'] = 'IREADY LEVEL READING END OF YEAR';
        $headr['column_ah'] = 'IREADY GROWTH POINTS MATH MID YEAR';
        $headr['column_ai'] = 'IREADY LEVELS MATH GROWTH MID YEAR';
        $headr['column_aj'] = 'IREADY GROWTH POINTS READING MID YEAR';
        $headr['column_ak'] = 'IREADY LEVELS READING GROWTH MID YEAR';
        $headr['column_al'] = 'IREADY GROWTH POINTS MATH END OF YEAR';
        $headr['column_am'] = 'IREADY LEVELS MATH GROWTH END OF YEAR';
        $headr['column_an'] = 'IREADY GROWTH POINTS READING END OF YEAR';
        $headr['column_ao'] = 'IREADY LEVELS READING GROWTH END OF YEAR';
        $headr['column_ap'] = 'FLUENCY Percentile';
        $headr['column_aq'] = 'VOCAB Percentile';
        $headr['column_ar'] = 'PROF Passage Reading';
        $headr['column_as'] = 'letter name accuracy';
        $headr['column_at'] = 'letter sound accuracy';
        $headr['column_au'] = 'word accuracy';
        $headr['column_av'] = 'phoneme accuracy';
        $headr['column_aw'] = 'READING RISK';
        $headr['column_ax'] = 'PROF MATH PERCENTILE';
        $headr['column_ay'] = 'MATH RISK';
        $headr['column_az'] = 'Progress Monitoring Test Given';
        $headr['column_ba'] = 'Progress Monitoring Accuracy Percentile';
        $headr['column_bb'] = 'STAR Assessment Math Fall';
        $headr['column_bc'] = 'STAR Assessment Reading Fall';
        $headr['column_bd'] = 'STAR Assessment Math Mid Year';
        $headr['column_be'] = 'STAR Assessment Reading Mid Year';
        $headr['column_bf'] = 'STAR Assessment Math End of Year';
        $headr['column_bg'] = 'STAR Assessment Reading End of Year';
        $headr['column_bh'] = 'STAR Assessment GROWTH Math Mid Year';
        $headr['column_bi'] = 'STAR Assessment GROWTH Reading Mid Year';
        $headr['column_bj'] = 'STAR Assessment GROWTH Math End of Year';
        $headr['column_bk'] = 'STAR Assessment GROWTH Reading End of Year';
        $headr['column_bl'] = 'Intervention class attendance';
        $headr['column_bm'] = 'IREADY MINUTES MATH';
        $headr['column_bn'] = 'IREADY MINUTES READING';
        $headr['column_bo'] = 'FRECKLE MINUTES MATH';
        $headr['column_bp'] = 'FRECKLE MINUTES READING';
        $headr['column_bq'] = 'Read 180 Minutes';
        $headr['column_br'] = 'Vmath Minutes';
        $headr['column_bs'] = 'Math 180 Minutes';
        $headr['column_bt'] = 'CLASS INFO';
        $headr['column_bu'] = 'Notes';
        $headr['column_bv'] = 'transmath minutes';
        $headr['column_bw'] = 'SST';
        $headr['column_bx'] = 'sped';
        $headr['column_by'] = 'ELD';
        $headr['column_bz'] = 'Options';
        return $headr;

    }

    protected function columnACADEquivalences() {
        $equivalences = [];
        $equivalences['Emerging K'] = -1;
        $equivalences['Early K'] =	0;
        $equivalences['Mid K'] = 0;
        $equivalences['Late K'] = 0;
        $equivalences['Level K'] = 0;
        $equivalences['Early 1'] = 1;
        $equivalences['Mid 1'] = 1;
        $equivalences['Late 1'] = 1;
        $equivalences['Level 1'] = 1;
        $equivalences['Early 2'] = 2;
        $equivalences['Mid 2'] = 2;
        $equivalences['Late 2'] = 2;
        $equivalences['Level 2'] = 2;
        $equivalences['Early 3'] = 3;
        $equivalences['Mid 3'] = 3;
        $equivalences['Late 3'] = 3;
        $equivalences['Level 3'] = 3;
        $equivalences['Early 4'] = 4;
        $equivalences['Mid 4'] = 4;
        $equivalences['Late 4'] = 4;
        $equivalences['Level 4'] = 4;
        $equivalences['Early 5'] = 5;
        $equivalences['Mid 5'] = 5;
        $equivalences['Late 5'] = 5;
        $equivalences['Level 5'] = 5;
        $equivalences['Early 6'] = 6;
        $equivalences['Mid 6'] = 6;
        $equivalences['Late 6'] = 6;
        $equivalences['Level 6'] = 6;
        $equivalences['Early 7'] = 7;
        $equivalences['Mid 7'] = 7;
        $equivalences['Late 7'] = 7;
        $equivalences['Level 7'] = 7;
        $equivalences['Early 8'] = 8;
        $equivalences['Mid 8'] = 8;
        $equivalences['Late 8'] = 8;
        $equivalences['Level 8'] = 8;
        $equivalences['Level 9'] = 9;
        $equivalences['Early 9'] = 9;
        $equivalences['Mid 9'] = 9;
        $equivalences['Level 10'] = 10;
        $equivalences['Early 10'] = 10;
        $equivalences['Mid 10'] = 10;
        $equivalences['Level 11'] =	11;
        $equivalences['Early 11'] = 11;
        $equivalences['Mid 11'] = 11;
        $equivalences['Early Algebra 1'] = 9;
        $equivalences['Mid Algebra 1'] = 9;
        $equivalences['Late Algebra 1'] = 9;
        $equivalences['Algebra 1'] = 9;
        $equivalences['Early Geometry'] = 10;
        $equivalences['Mid Geometry'] = 10;
        $equivalences['Late Geometry'] = 10;
        $equivalences['Geometry'] = 10;
        $equivalences['Early Algebra 2'] = 11;
        $equivalences['Mid Algebra 2'] = 11;
        $equivalences['Late Algebra 2'] = 11;
        $equivalences['Algebra 2'] = 11;
        $equivalences['Early CCR Math'] = 9;
        $equivalences['Mid CCR Math'] = 9;
        $equivalences['Late CCR Math'] = 9;
        $equivalences['CCR Math'] = 9;
        //New Equivalences
        $equivalences['Grade K'] = 0;
        $equivalences['Grade 1'] = 1;
        $equivalences['Grade 2'] = 2;
        $equivalences['Grade 3'] = 3;
        $equivalences['Grade 4'] = 4;
        $equivalences['Grade 5'] = 5;
        $equivalences['Grade 6'] = 6;
        $equivalences['Grade 7'] = 7;
        $equivalences['Grade 8'] = 8;
        $equivalences['Grade 9'] = 9;
        $equivalences['Grade 10'] = 10;
        $equivalences['Grade 11'] = 11;
        $equivalences['Grade 12'] = 12;

        return $equivalences;
    }

    public static function getTableName()
        {
            return (new self())->getTable();
        }
        protected function removeRecordsOnCurrentCycle($cycle) {
            $this->where('cycle_id',$cycle->id)->delete();
        }

        protected function checkIfStudentAlreadyExistsOnCycle($cycle,$student) {
            $rows = $this->where('cycle_id',$cycle->id)
                        ->where('student_id',$student->student_id)
                        ->get();
            if ($rows->isNotEmpty()) {
                return $rows;
            }
            return false;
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
            //dd("here",$teacherId,$studentID,$cycle);
        }

        public function teacherStudent(Cycle $cycle) {

            $tmp = $this->belongsTo(TeacherStudent::class,'teacher_id','teacher_id');
            return $tmp->where("cycle_id",$cycle->id)->first();
        }

        public function studentList(Cycle $cycle) {

            $tmp = $this->belongsTo(StudentList::class,'student_id','student_id');
            return $tmp->where("cycle_id",$cycle->id)->first();
        }

        public static function getProgramName($cycle,$studentId) {
            $student_accounts = StudentAccounts::getAllRecordsByStudentIDOnCycle($cycle,$studentId);
            $programName = "";
            if ($student_accounts) {
                $programName = str_replace("Independent Study - " , "", $student_accounts[0]->column_h);
            }
            return $programName;
        }
        public static function getCaasppMath($cycle,$studentId) {
            $caasppsMath = Caaspp::getAllRecordsByStudentIDOnCycle($cycle,$studentId,"02");
            $fieldValue = "";
            if ($caasppsMath && isset($caasppsMath[0]) && ($caasppsMath[0]->column_a == "02" || $caasppsMath[0]->column_a == "2")) {
                $fieldValue = $caasppsMath[0]->column_ev  ?? '';
            } elseif ($caasppsMath && isset($caasppsMath[1]) && ($caasppsMath[1]->column_a == "02" || $caasppsMath[1]->column_a == "2")) {
                $fieldValue = $caasppsMath[1]->column_ev  ?? '';
            }
            return $fieldValue;
        }

        public static function getCaasppReading($cycle,$studentId) {
            $caasppsReading = Caaspp::getAllRecordsByStudentIDOnCycle($cycle,$studentId,"01");
            $fieldValue = "";
            if ($caasppsReading && isset($caasppsReading[0]) && ($caasppsReading[0]->column_a == "01" || $caasppsReading[0]->column_a == "1")) {
                $fieldValue = $caasppsReading[0]->column_ev  ?? '';
            } elseif ($caasppsReading && isset($caasppsReading[1]) && ($caasppsReading[1]->column_a == "01" || $caasppsReading[1]->column_a == "1")) {
                $fieldValue = $caasppsReading[1]->column_ev  ?? '';
            }
            return $fieldValue;

        }
        public static function getTutorSessions($cycle,$studentId) {
            $tutor = Tutor::getAllRecordsByStudentIDOnCycle($cycle,$studentId);
            $fieldValue = "";
            if ($tutor) {
                $fieldValue = $tutor[0]?$tutor[0]['column_j']:'';
            }
            return $fieldValue;

        }
}
