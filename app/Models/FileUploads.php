<?php

namespace App\Models;

use App\Helpers\JMHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Filesystem\Filesystem;



class FileUploads extends Model
{
    use HasFactory;

    protected $table = "file_uploads";
    protected $fillable = [
        'created_by',
        'uploaded_on',
        'processed_on',
        'status',
        'cycle_id',
        'table_name',
        'file_name',
        'file_path',
        "cols_expected",
        "num_of_rows",
        "num_of_cols",
        "error_reported"
    ];

    public function __construct()
    {
        set_time_limit(0);
        ini_set('memory_limit','-1');
    }

    protected function removeAnyUnusedgUpload($table) {
        $this->where("created_by",Auth::id())
                ->where("table_name",$table)
                ->where('status',0)
                ->delete();

    }

    protected function markAnyUnusedUpload($table) {
        $this->where("created_by",Auth::id())
                ->where("table_name",$table)
                ->where('status',0)
                ->update(['status'=>2]);

    }

    protected function checkIfCreateOrReplace($table) {
        $row = $this->where("created_by",Auth::id())
                    ->where("table_name",$table)
                    ->where("uploaded_on",date("Y-m-d"))
                    ->where('status',0)
                    ->first();
        return $row;
    }

    protected function checkForFileToUpload($table) {
        $row = $this->where("created_by",Auth::id())
                    ->where("table_name",'data_file_' . $table)
                    ->where('status',0)
                    ->first();
        if ($row) {
            return true;
        }
        return false;
    }
    protected function returnFileToUploadInfo($table) {
        $row = $this->where("created_by",Auth::id())
                    ->where("table_name",'data_file_' . $table)
                    ->where('status',0)
                    ->first();
        if ($row) {
            return $row;
        }
        return false;
    }
    protected function returnLastUploadedFileInfo($table) {
        $row = $this->where("created_by",Auth::id())
                    ->where("table_name",'data_file_' . $table)
                    ->where('status',1)
                    ->latest()
                    ->first();
        if ($row) {
            return $row;
        }
        return false;
    }

    protected function uploadFile() {

    }

    protected function processUpload($request) {

        $cycle = Cycle::getCurrentCycle();
        $table = $request->my_table_name;
        if (!$cycle) {
            $fileErrors[] = "No available cycle to run ";
            return redirect('admin/consolidate')->with('errorMessage_'. $table, $fileErrors);
        }
        $criticalError = 0;
        $fileToUploadInfo = FileUploads::returnFileToUploadInfo($table);
        if ($fileToUploadInfo) {
            $tableColumnInfo = DB::select('SHOW FULL COLUMNS FROM '. $table);
            if ($table == "teacher_students") {
                $numOfColumns = count($tableColumnInfo) - 9; // remove ids
            } else {
                $numOfColumns = count($tableColumnInfo) - 7; // remove ids
            }
            //dd($numOfColumns);
            $row = 1;
            $path = storage_path('app/');
            $fileName = $path . $fileToUploadInfo->file_path . "/". $fileToUploadInfo->file_name;
            $fileErrors = [];
            $hasError = 0;
            $colsToCheck = 0;
            $rowsToLoad = [];
            $fileToUploadInfo->cols_expected  = $numOfColumns;
            if (file_exists($fileName)) {
                if (($handle = fopen($fileName, "r")) !== FALSE) {
                    while (($data = fgetcsv($handle, 10000, ",")) !== FALSE) {

                        $data = array_map(function($e) { return rtrim($e, "\n\r"); }, $data);
                        foreach ($data as $k => $field) {
                            $field = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $field);
                            $field = preg_replace('/\s+/S', " ", $field);
                            $field = str_replace(array("\r\n", "\r", "\n", "\t"), ' ', $field);
                            $field = trim(preg_replace("/(\s*[\r\n]+\s*|\s+)/", ' ', $field));
                            $data[$k] = $field;
                        }
                        if ($row >= 1) {
                            foreach ($data as $tmp) {
                                if (!empty($tmp)) {
                                    $colsToCheck++;
                                }
                            }
                        }
                        if ($numOfColumns > count($data)) {
                            $tmpMsg = 'Row ' . $row . ' has ' . count($data) . ' columns and we are expecting ' .  $numOfColumns;
                            $fileErrors[] = $tmpMsg;
                            if ($hasError==0) {
                                $fileToUploadInfo->num_of_cols  = count($data);
                                $fileToUploadInfo->error_reported  = $tmpMsg;
                            }
                            $hasError = 1;
                        }
                        if ($numOfColumns < count($data)) {
                            $fileErrors[] = 'Row ' . $row . ' has ' . count($data) . ' columns and we are expecting ' .  $numOfColumns;
                            //$hasError = 1;
                        }

                        if ($row > 1) {
                            $rowsToLoad[] = $data; // to prepare to load into tables after validation
                            if ($hasError==0) {
                                $fileToUploadInfo->num_of_cols  = count($data);
                            }
                        }
                        $row++;
                    }
                }
                $fileToUploadInfo->num_of_rows  = $row;
                if ($hasError == 0) {
                    $loadMethod = 'loadRecords_on_'.$table;
                    $inserts = $this->$loadMethod($rowsToLoad,$cycle);
                    $tmpMsg = "Table ". $table . " successfully " . $inserts . " records inserted ";
                    $fileErrors[] = $tmpMsg;
                    $fileToUploadInfo->error_reported  = $tmpMsg;
                    $this->removeFileAndUpdateProcess($fileToUploadInfo,$fileName);
                } else {
                    $fileToUploadInfo->error_reported  = $tmpMsg;
                }
                $fileToUploadInfo->save();
            } else {
                $tmpMsg  = "File seems was deleted or dont Exists";
                $fileToUploadInfo->error_reported  = $tmpMsg;
                $fileErrors[] = $tmpMsg;
                $hasError == 1;
                $this->removeFileAndUpdateProcess($fileToUploadInfo,$fileName);
            }
            return [
                'hasError' => $hasError,
                'fileErrors' => $fileErrors,
                'table' => $table
            ];
        } else {
            return [
                'hasError' => "",
                'fileErrors' => "",
                'table' => $table
            ];
        }
    }

    protected function csvToArray($file, $delimiter) {
        if (($handle = fopen($file, 'r')) !== FALSE) {

            $i = 0;
            while (($lineArray = fgetcsv($handle, 4000, $delimiter, '"')) !== FALSE) {
                if (count($lineArray) == 1 && is_null($lineArray[0])) {
                    continue;
                }
                for ($j = 0; $j < count($lineArray); $j++) {
                    $arr[$i][$j] = trim($lineArray[$j]);
                }
                $i++;
            }
            fclose($handle);
        }
        return $arr;
    }



    protected function loadRecords_on_easy_cbm_falls($rows,Cycle $cycle) {
        EasyCBMFall::removeRecordsOnCurrentCycle($cycle);

        $inserts = 0;
        foreach ($rows as $row) {
            if (getenv("APP_ENV") == "PROD" || getenv("IS_TESTING")=="Y") {
                $row[0] = encrypt($row[0]); //HIPPA & ERPA
                $row[1] = encrypt($row[1]); //HIPPA & ERPA
                //$row[2] = encrypt($row[2]); //HIPPA & ERPA
            }
            $i = 0;
            $data = [
                'created_by' => Auth::id(), //created_by
                'student_id' => $row[2], //student_id
                'cycle_id' => $cycle->id, //student_id
                'column_a'  => $row[$i++], //last
                'column_b'  => $row[$i++], //first
                'column_c'  => $row[$i++], //student_id
                'column_d'  => $row[$i++], //student_dob
                'column_e'  => $row[$i++], //student_easycbmid
                'column_f'  => $row[$i++], //student_gender
                'column_g'  => $row[$i++], //student_grade
                'column_h'  => $row[$i++], //student_sped
                'column_i'  => $row[$i++], //student_ethnicity
                'column_j'  => $row[$i++], //student_race
                'column_k'  => $row[$i++], //student_ell
                'column_l'  => $row[$i++], //student_active
                'column_m'  => $row[$i++], //building_name
                'column_n'  => $row[$i++], //district_data_1
                'column_o'  => $row[$i++], //district_data_2
                'column_p'  => $row[$i++], //district_data_3
                'column_q'  => $row[$i++], //district_data_4
                'column_r'  => $row[$i++], //district_data_5
                'column_s'  => $row[$i++], //letter_names_score
                'column_t'  => $row[$i++], //letter_names_percentile
                'column_u'  => $row[$i++], //letter_names_accuracy
                'column_v'  => $row[$i++], //letter_sounds_score
                'column_w'  => $row[$i++], //letter_sounds_percentile
                'column_x'  => $row[$i++], //letter_sounds_accuracy
                'column_y'  => $row[$i++], //proficient_reading_score
                'column_z'  => $row[$i++], //proficient_reading_percentile
                'column_aa'  => $row[$i++], //proficient_reading_accuracy
                'column_ab'  => $row[$i++], //Lexile Suggestion
                'column_ac'  => $row[$i++], //passage_reading_fluency_score
                'column_ad'  => $row[$i++], //passage_reading_fluency_percentile
                'column_ae'  => $row[$i++], //passage_reading_fluency_accuracy
                'column_af'  => $row[$i++], //phoneme_segmenting_score
                'column_ag'  => $row[$i++], //phoneme_segmenting_percentile
                'column_ah'  => $row[$i++], //phoneme_segmenting_accuracy
                'column_ai'  => $row[$i++], //vocabulary_score
                'column_aj'  => $row[$i++], //vocabulary_percentile
                'column_ak'  => $row[$i++], //vocabulary_accuracy
                'column_al'  => $row[$i++], //word_reading_fluency_score
                'column_am'  => $row[$i++], //word_reading_fluency_percentile
                'column_an'  => $row[$i++], //word_reading_fluency_accuracy
                'column_ao'  => $row[$i++], //proficient_math_benchmark_score
                'column_ap'  => $row[$i++], //proficient_math_benchmark_percentile
                'column_aq'  => $row[$i++], //proficient_math_benchmark_accuracy
                'column_ar'  => $row[$i++], //proficient_math_benchmark_sp_count
                'column_as'  => $row[$i++], //reading_risk
                'column_at'  => $row[$i++], //math_risk
                'column_au'  => $row[$i++], //date_of_assessment
                'column_av'  => $row[$i++], //academic_year
                'column_aw'  => $row[$i++], //season
                'column_ax'  => $row[$i++], //rows_for_this_student
            ];
            EasyCBMFall::create($data);
            $inserts++;
        }
        $table = EasyCBMFall::getTableName();
        $this->reprocessTeacherStudentForATable($table,$cycle);
        return $inserts;
    }

    protected function loadRecords_on_easy_cbm_progmons($rows,Cycle $cycle) {
        EasyCBMProgMon::removeRecordsOnCurrentCycle($cycle);
        $inserts = 0;
        foreach ($rows as $row) {
            if (getenv("APP_ENV") == "PROD" || getenv("IS_TESTING")=="Y") {
                $row[0] = encrypt($row[0]); //HIPPA & ERPA
                $row[1] = encrypt($row[1]); //HIPPA & ERPA
                //$row[2] = encrypt($row[2]); //HIPPA & ERPA
            }
            $i = 0;
            $data = [
                'created_by' => Auth::id(), //created_by
                'student_id' => $row[2], //student_id
                'cycle_id' => $cycle->id, //student_id
                'column_a' => $row[$i++], //last
                'column_b' => $row[$i++], //first
                'column_c' => $row[$i++], //student_id
                'column_d' => $row[$i++], //student_dob
                'column_e' => $row[$i++], //student_easycbmid
                'column_f' => $row[$i++], //student_grade
                'column_g' => $row[$i++], //student_gender
                'column_h' => $row[$i++], //student_sped
                'column_i' => $row[$i++], //student_ethnicity
                'column_j' => $row[$i++], //student_race
                'column_k' => $row[$i++], //student_ell
                'column_l' => $row[$i++], //student_active
                'column_m' => $row[$i++], //building_name
                'column_n' => $row[$i++], //district_data_1
                'column_o' => $row[$i++], //district_data_2
                'column_p' => $row[$i++], //district_data_3
                'column_q' => $row[$i++], //district_data_4
                'column_r' => $row[$i++], //district_data_5
                'column_s' => $row[$i++], //measure_type
                'column_t' => $row[$i++], //measure_grade
                'column_u' => $row[$i++], //measure_form
                'column_v' => $row[$i++], //score
                'column_w' => $row[$i++], //accuracy
                'column_x' => $row[$i++], //date_given
                'column_y' => $row[$i++], //academic_year
            ];
            EasyCBMProgMon::create($data);
            $inserts++;
        }
        $table = EasyCBMFall::getTableName();
        $this->reprocessTeacherStudentForATable($table,$cycle);
        return $inserts;
    }

    protected function loadRecords_on_freckle_minutes($rows,Cycle $cycle) {
        FreckleMinutes::removeRecordsOnCurrentCycle($cycle);
        $inserts = 0;
        foreach ($rows as $row) {
            if (getenv("APP_ENV") == "PROD" || getenv("IS_TESTING")=="Y") {
                $row[0] = encrypt($row[0]); //HIPPA & ERPA
            }
            $i = 0;
            $data = [
                'created_by' => Auth::id(), //created_by
                'student_id' => $row[1], //student_id
                'cycle_id' => $cycle->id, //student_id
                'column_a' => $row[$i++], //STUDENT_NAME
                'column_b' => $row[$i++], //SIS_ID
                'column_c' => $row[$i++], //TOTAL_SESSIONS
                'column_d' => $row[$i++], //TOTAL_MINUTES
                'column_e' => $row[$i++], //MATH_SESSIONS
                'column_f' => $row[$i++], //ELA_SESSIONS
                'column_g' => $row[$i++], //SOCIAL_STUDIES_SESSIONS
                'column_h' => $row[$i++], //SCIENCE_SESSIONS
                'column_i' => $row[$i++], //MINS_SPENT_IN_MATH
                'column_j' => $row[$i++], //MINS_SPENT_IN_ELA
                'column_k' => $row[$i++], //MINS_SPENT_IN_SOCIAL_STUDIES
                'column_l' => $row[$i++], //MINS_SPENT_IN_SCIENCE
                'column_m' => $row[$i++], //TEACHERS
                'column_n' => $row[$i++], //SCHOOLS
            ];
            FreckleMinutes::create($data);
            $inserts++;
        }
        $table = EasyCBMFall::getTableName();
        $this->reprocessTeacherStudentForATable($table,$cycle);
        return $inserts;
    }

    protected function loadRecords_on_i_ready_math_boys($rows,Cycle $cycle) {
        IReadyMathBOY::removeRecordsOnCurrentCycle($cycle);
        $inserts = 0;
        foreach ($rows as $row) {
            if (getenv("APP_ENV") == "PROD" || getenv("IS_TESTING")=="Y") {
                $row[0] = encrypt($row[0]); //HIPPA & ERPA
                $row[1] = encrypt($row[1]); //HIPPA & ERPA
                //$row[2] = encrypt($row[2]); //HIPPA & ERPA
            }
            $i = 0;
            $data = [
                'created_by' => Auth::id(), //created_by
                'student_id' => $row[2], //student_id
                'cycle_id' => $cycle->id, //
                'column_a' => $row[$i++], //Last Name
                'column_b' => $row[$i++], //First Name
                'column_c' => $row[$i++], //Student ID
                'column_d' => $row[$i++], //Student Grade
                'column_e' => $row[$i++], //Academic Year
                'column_f' => $row[$i++], //School
                'column_g' => $row[$i++], //Enrolled
                'column_h' => $row[$i++], //District State ID
                'column_i' => $row[$i++], //Account State ID
                'column_j' => $row[$i++], //School State ID
                'column_k' => $row[$i++], //Student State ID
                'column_l' => $row[$i++], //User Name
                'column_m' => $row[$i++], //Sex
                'column_n' => $row[$i++], //Hispanic or Latino
                'column_o' => $row[$i++], //Race
                'column_p' => $row[$i++], //English Language Learner
                'column_q' => $row[$i++], //Special Education
                'column_r' => $row[$i++], //Economically Disadvantaged
                'column_s' => $row[$i++], //Migrant
                'column_t' => $row[$i++], //Class(es)
                'column_u' => $row[$i++], //Class Teacher(s)
                'column_v' => $row[$i++], //Report Group(s)
                'column_w' => $row[$i++], //Start Date
                'column_x' => $row[$i++], //Completion Date
                'column_y' => $row[$i++], //Baseline Diagnostic (Y/N)
                'column_z' => $row[$i++], //Most Recent Diagnostic YTD (Y/N)
                'column_aa' => $row[$i++], //Duration (min)
                'column_ab' => $row[$i++], //Rush Flag
                'column_ac' => $row[$i++], //Overall Scale Score
                'column_ad' => $row[$i++], //Overall Placement
                'column_ae' => $row[$i++], //Overall Relative Placement
                'column_af' => $row[$i++], //Percentile
                'column_ag' => $row[$i++], //Grouping
                'column_ah' => $row[$i++], //Quantile Measure
                'column_ai' => $row[$i++], //Quantile Range
                'column_aj' => $row[$i++], //Number and Operations Scale Score
                'column_ak' => $row[$i++], //Number and Operations Placement
                'column_al' => $row[$i++], //Number and Operations Relative Placement
                'column_am' => $row[$i++], //Algebra and Algebraic Thinking Scale Score
                'column_an' => $row[$i++], //Algebra and Algebraic Thinking Placement
                'column_ao' => $row[$i++], //Algebra and Algebraic Thinking Relative Placement
                'column_ap' => $row[$i++], //Measurement and Data Scale Score
                'column_aq' => $row[$i++], //Measurement and Data Placement
                'column_ar' => $row[$i++], //Measurement and Data Relative Placement
                'column_as' => $row[$i++], //Geometry Scale Score
                'column_at' => $row[$i++], //Geometry Placement
                'column_au' => $row[$i++], //Geometry Relative Placement
                'column_av' => $row[$i++], //Diagnostic Gain
                'column_aw' => $row[$i++], //Annual Typical Growth Measure
                'column_ax' => $row[$i++], //Annual Stretch Growth Measure
                'column_ay' => $row[$i++], //Percent Progress to Annual Typical Growth (%)
                'column_az' => $row[$i++], //Percent Progress to Annual Stretch Growth (%)
                'column_ba' => $row[$i++], //Mid On Grade Level Scale Score
                'column_bb' => $row[$i++], //504 Plan
                'column_bc' => $row[$i++], //English Language Acquisition
                'column_bd' => $row[$i++], //Foster Youth
                'column_be' => $row[$i++], //Gifted and Talented (GATE)
                'column_bf' => $row[$i++], //Homeless Youth
                'column_bg' => $row[$i++], //Student with Disabilities
                'column_bh' => $row[$i++], //Transitional Kindergarten

            ];
            IReadyMathBOY::create($data);
            $inserts++;
        }
        $table = EasyCBMFall::getTableName();
        $this->reprocessTeacherStudentForATable($table,$cycle);
        return $inserts;
    }
    protected function loadRecords_on_i_ready_math_eoy_s($rows,Cycle $cycle) {
        IReadyMathEOY::removeRecordsOnCurrentCycle($cycle);
        $inserts = 0;
        foreach ($rows as $row) {
            if (getenv("APP_ENV") == "PROD" || getenv("IS_TESTING")=="Y") {
                $row[0] = encrypt($row[0]); //HIPPA & ERPA
                $row[1] = encrypt($row[1]); //HIPPA & ERPA
                //$row[2] = encrypt($row[2]); //HIPPA & ERPA
            }
            $i = 0;
            $data = [
                'created_by' => Auth::id(), //created_by
                'student_id' => $row[2], //student_id
                'cycle_id' => $cycle->id, //
                'column_a' => $row[$i++], //Last Name
                'column_b' => $row[$i++], //First Name
                'column_c' => $row[$i++], //student_id
                'column_d' => $row[$i++], //Enrolled
                'column_e' => $row[$i++], //Student Grade
                'column_f' => $row[$i++], //Academic Year
                'column_g' => $row[$i++], //School
                'column_h' => $row[$i++], //Subject
                'column_i' => $row[$i++], //User Name
                'column_j' => $row[$i++], //Sex
                'column_k' => $row[$i++], //Hispanic or Latino
                'column_l' => $row[$i++], //Race
                'column_m' => $row[$i++], //English Language Learner
                'column_n' => $row[$i++], //Special Education
                'column_o' => $row[$i++], //Economically Disadvantaged
                'column_p' => $row[$i++], //Migrant
                'column_q' => $row[$i++], //Class(es)
                'column_r' => $row[$i++], //Class Teacher(s)
                'column_s' => $row[$i++], //Report Group(s)
                'column_t' => $row[$i++], //Number of Completed Diagnostics during the time frame
                'column_u' => $row[$i++], //Annual Typical Growth Measure
                'column_v' => $row[$i++], //Annual Stretch Growth Measure
                'column_w' => $row[$i++], //Diagnostic Gain (Note: negative gains=zero)
                'column_x' => $row[$i++], //Diagnostic: Start Date (Most Recent)
                'column_y' => $row[$i++], //Diagnostic: Completion Date (Most Recent)
                'column_z' => $row[$i++], //Diagnostic: Time on Task (min) (Most Recent)
                'column_aa' => $row[$i++], //Diagnostic: Rush Flag (Most Recent)
                'column_ab' => $row[$i++], //Diagnostic: Overall Scale Score (Most Recent)
                'column_ac' => $row[$i++], //Diagnostic: Overall Placement (Most Recent)
                'column_ad' => $row[$i++], //Diagnostic: Percentile (Most Recent)
                'column_ae' => $row[$i++], //Diagnostic: Overall Relative Placement (Most Recent)
                'column_af' => $row[$i++], //Diagnostic: Tier (Most Recent)
                'column_ag' => $row[$i++], //Diagnostic: Quantile Measure (Most Recent)
                'column_ah' => $row[$i++], //Diagnostic: Quantile Range (Most Recent)
                'column_ai' => $row[$i++], //Diagnostic: Grouping (Most Recent)
                'column_aj' => $row[$i++], //Diagnostic: Start Date (1)
                'column_ak' => $row[$i++], //Diagnostic: Completion Date (1)
                'column_al' => $row[$i++], //Diagnostic: Time on Task (min) (1)
                'column_am' => $row[$i++], //Diagnostic: Rush Flag (1)
                'column_an' => $row[$i++], //Diagnostic: Overall Scale Score (1)
                'column_ao' => $row[$i++], //Diagnostic: Overall Placement (1)
                'column_ap' => $row[$i++], //Diagnostic: Percentile (1)
                'column_aq' => $row[$i++], //Diagnostic: Overall Relative Placement (1)
                'column_ar' => $row[$i++], //Diagnostic: Tier (1)
                'column_as' => $row[$i++], //Diagnostic: Start Date (2)
                'column_at' => $row[$i++], //Diagnostic: Completion Date (2)
                'column_au' => $row[$i++], //Diagnostic: Time on Task (min) (2)
                'column_av' => $row[$i++], //Diagnostic: Rush Flag (2)
                'column_aw' => $row[$i++], //Diagnostic: Overall Scale Score (2)
                'column_ax' => $row[$i++], //Diagnostic: Overall Placement (2)
                'column_ay' => $row[$i++], //Diagnostic: Percentile (2)
                'column_az' => $row[$i++], //Diagnostic: Overall Relative Placement (2)
                'column_ba' => $row[$i++], //Diagnostic: Tier (2)
                'column_bb' => $row[$i++], //Diagnostic: Start Date (3)
                'column_bc' => $row[$i++], //Diagnostic: Completion Date (3)
                'column_bd' => $row[$i++], //Diagnostic: Time on Task (min) (3)
                'column_be' => $row[$i++], //Diagnostic: Rush Flag (3)
                'column_bf' => $row[$i++], //Diagnostic: Overall Scale Score (3)
                'column_bg' => $row[$i++], //Diagnostic: Overall Placement (3)
                'column_bh' => $row[$i++], //Diagnostic: Percentile (3)
                'column_bi' => $row[$i++], //Diagnostic: Overall Relative Placement (3)
                'column_bj' => $row[$i++], //Diagnostic: Tier (3)
                'column_bk' => $row[$i++], //Diagnostic: Start Date (4)
                'column_bl' => $row[$i++], //Diagnostic: Completion Date (4)
                'column_bm' => $row[$i++], //Diagnostic: Time on Task (min) (4)
                'column_bn' => $row[$i++], //Diagnostic: Rush Flag (4)
                'column_bo' => $row[$i++], //Diagnostic: Overall Scale Score (4)
                'column_bp' => $row[$i++], //Diagnostic: Overall Placement (4)
                'column_bq' => $row[$i++], //Diagnostic: Percentile (4)
                'column_br' => $row[$i++], //Diagnostic: Overall Relative Placement (4)
                'column_bs' => $row[$i++], //Diagnostic: Tier (4)
                'column_bt' => $row[$i++], //Diagnostic: Start Date (5)
                'column_bu' => $row[$i++], //Diagnostic: Completion Date (5)
                'column_bv' => $row[$i++], //Diagnostic: Time on Task (min) (5)
                'column_bw' => $row[$i++], //Diagnostic: Rush Flag (5)
                'column_bx' => $row[$i++], //Diagnostic: Overall Scale Score (5)
                'column_by' => $row[$i++], //Diagnostic: Overall Placement (5)
                'column_bz' => $row[$i++], //Diagnostic: Percentile (5)
                'column_ca' => $row[$i++], //Diagnostic: Overall Relative Placement (5)
                'column_cb' => $row[$i++], //Diagnostic: Tier (5)
                'column_cc' => $row[$i++], //Instruction: Overall Lessons Passed
                'column_cd' => $row[$i++], //Instruction: Overall Lessons Not Passed
                'column_ce' => $row[$i++], //Instruction: Overall Lessons Completed
                'column_cf' => $row[$i++], //Instruction: Overall Pass Rate (%)
                'column_cg' => $row[$i++], //Instruction: Overall Time on Task (min)
            ];
            IReadyMathEOY::create($data);
            $inserts++;
        }
        $table = EasyCBMFall::getTableName();
        $this->reprocessTeacherStudentForATable($table,$cycle);
        return $inserts;
    }
    protected function loadRecords_on_i_ready_math_mid_years($rows,Cycle $cycle) {
        IReadyMathMidYear::removeRecordsOnCurrentCycle($cycle);
        $inserts = 0;
        foreach ($rows as $row) {
            if (getenv("APP_ENV") == "PROD" || getenv("IS_TESTING")=="Y") {
                $row[0] = encrypt($row[0]); //HIPPA & ERPA
                $row[1] = encrypt($row[1]); //HIPPA & ERPA
                //$row[2] = encrypt($row[2]); //HIPPA & ERPA
            }
            $i = 0;
            $data = [
                'created_by' => Auth::id(), //created_by
                'student_id' => $row[2], //student_id
                'cycle_id' => $cycle->id, //
                'column_a' => $row[$i++], //Last Name
                'column_b' => $row[$i++], //First Name
                'column_c' => $row[$i++], //student_id
                'column_d' => $row[$i++], //Enrolled
                'column_e' => $row[$i++], //Student Grade
                'column_f' => $row[$i++], //Academic Year
                'column_g' => $row[$i++], //School
                'column_h' => $row[$i++], //Subject
                'column_i' => $row[$i++], //User Name
                'column_j' => $row[$i++], //Sex
                'column_k' => $row[$i++], //Hispanic or Latino
                'column_l' => $row[$i++], //Race
                'column_m' => $row[$i++], //English Language Learner
                'column_n' => $row[$i++], //Special Education
                'column_o' => $row[$i++], //Economically Disadvantaged
                'column_p' => $row[$i++], //Migrant
                'column_q' => $row[$i++], //Class(es)
                'column_r' => $row[$i++], //Class Teacher(s)
                'column_s' => $row[$i++], //Report Group(s)
                'column_t' => $row[$i++], //Number of Completed Diagnostics during the time frame
                'column_u' => $row[$i++], //Annual Typical Growth Measure
                'column_v' => $row[$i++], //Annual Stretch Growth Measure
                'column_w' => $row[$i++], //Diagnostic Gain (Note: negative gains=zero)
                'column_x' => $row[$i++], //Diagnostic: Start Date (Most Recent)
                'column_y' => $row[$i++], //Diagnostic: Completion Date (Most Recent)
                'column_z' => $row[$i++], //Diagnostic: Time on Task (min) (Most Recent)
                'column_aa' => $row[$i++], //Diagnostic: Rush Flag (Most Recent)
                'column_ab' => $row[$i++], //Diagnostic: Overall Scale Score (Most Recent)
                'column_ac' => $row[$i++], //Diagnostic: Overall Placement (Most Recent)
                'column_ad' => $row[$i++], //Diagnostic: Percentile (Most Recent)
                'column_ae' => $row[$i++], //Diagnostic: Overall Relative Placement (Most Recent)
                'column_af' => $row[$i++], //Diagnostic: Tier (Most Recent)
                'column_ag' => $row[$i++], //Diagnostic: Quantile Measure (Most Recent)
                'column_ah' => $row[$i++], //Diagnostic: Quantile Range (Most Recent)
                'column_ai' => $row[$i++], //Diagnostic: Grouping (Most Recent)
                'column_aj' => $row[$i++], //Diagnostic: Start Date (1)
                'column_ak' => $row[$i++], //Diagnostic: Completion Date (1)
                'column_al' => $row[$i++], //Diagnostic: Time on Task (min) (1)
                'column_am' => $row[$i++], //Diagnostic: Rush Flag (1)
                'column_an' => $row[$i++], //Diagnostic: Overall Scale Score (1)
                'column_ao' => $row[$i++], //Diagnostic: Overall Placement (1)
                'column_ap' => $row[$i++], //Diagnostic: Percentile (1)
                'column_aq' => $row[$i++], //Diagnostic: Overall Relative Placement (1)
                'column_ar' => $row[$i++], //Diagnostic: Tier (1)
                'column_as' => $row[$i++], //Diagnostic: Start Date (2)
                'column_at' => $row[$i++], //Diagnostic: Completion Date (2)
                'column_au' => $row[$i++], //Diagnostic: Time on Task (min) (2)
                'column_av' => $row[$i++], //Diagnostic: Rush Flag (2)
                'column_aw' => $row[$i++], //Diagnostic: Overall Scale Score (2)
                'column_ax' => $row[$i++], //Diagnostic: Overall Placement (2)
                'column_ay' => $row[$i++], //Diagnostic: Percentile (2)
                'column_az' => $row[$i++], //Diagnostic: Overall Relative Placement (2)
                'column_ba' => $row[$i++], //Diagnostic: Tier (2)
                'column_bb' => $row[$i++], //Diagnostic: Start Date (3)
                'column_bc' => $row[$i++], //Diagnostic: Completion Date (3)
                'column_bd' => $row[$i++], //Diagnostic: Time on Task (min) (3)
                'column_be' => $row[$i++], //Diagnostic: Rush Flag (3)
                'column_bf' => $row[$i++], //Diagnostic: Overall Scale Score (3)
                'column_bg' => $row[$i++], //Diagnostic: Overall Placement (3)
                'column_bh' => $row[$i++], //Diagnostic: Percentile (3)
                'column_bi' => $row[$i++], //Diagnostic: Overall Relative Placement (3)
                'column_bj' => $row[$i++], //Diagnostic: Tier (3)
                'column_bk' => $row[$i++], //Diagnostic: Start Date (4)
                'column_bl' => $row[$i++], //Diagnostic: Completion Date (4)
                'column_bm' => $row[$i++], //Diagnostic: Time on Task (min) (4)
                'column_bn' => $row[$i++], //Diagnostic: Rush Flag (4)
                'column_bo' => $row[$i++], //Diagnostic: Overall Scale Score (4)
                'column_bp' => $row[$i++], //Diagnostic: Overall Placement (4)
                'column_bq' => $row[$i++], //Diagnostic: Percentile (4)
                'column_br' => $row[$i++], //Diagnostic: Overall Relative Placement (4)
                'column_bs' => $row[$i++], //Diagnostic: Tier (4)
                'column_bt' => $row[$i++], //Diagnostic: Start Date (5)
                'column_bu' => $row[$i++], //Diagnostic: Completion Date (5)
                'column_bv' => $row[$i++], //Diagnostic: Time on Task (min) (5)
                'column_bw' => $row[$i++], //Diagnostic: Rush Flag (5)
                'column_bx' => $row[$i++], //Diagnostic: Overall Scale Score (5)
                'column_by' => $row[$i++], //Diagnostic: Overall Placement (5)
                'column_bz' => $row[$i++], //Diagnostic: Percentile (5)
                'column_ca' => $row[$i++], //Diagnostic: Overall Relative Placement (5)
                'column_cb' => $row[$i++], //Diagnostic: Tier (5)
                'column_cc' => $row[$i++], //Instruction: Overall Lessons Passed
                'column_cd' => $row[$i++], //Instruction: Overall Lessons Not Passed
                'column_ce' => $row[$i++], //Instruction: Overall Lessons Completed
                'column_cf' => $row[$i++], //Instruction: Overall Pass Rate (%)
                'column_cg' => $row[$i++], //Instruction: Overall Time on Task (min)
            ];
            IReadyMathMidYear::create($data);
            $inserts++;
        }
        $table = EasyCBMFall::getTableName();
        $this->reprocessTeacherStudentForATable($table,$cycle);
        return $inserts;
    }
    protected function loadRecords_on_i_ready_reading_boy_s($rows,Cycle $cycle) {
        IReadyReadingBOY::removeRecordsOnCurrentCycle($cycle);
        $inserts = 0;
        foreach ($rows as $row) {
            if (getenv("APP_ENV") == "PROD" || getenv("IS_TESTING")=="Y") {
                $row[0] = encrypt($row[0]); //HIPPA & ERPA
                $row[1] = encrypt($row[1]); //HIPPA & ERPA
                //$row[2] = encrypt($row[2]); //HIPPA & ERPA
            }
            $i = 0;
            $data = [
                'created_by' => Auth::id(), //created_by
                'student_id' => $row[2], //student_id
                'cycle_id' => $cycle->id, //
                'column_a' => $row[$i++], //Last Name
                'column_b' => $row[$i++], //First Name
                'column_c' => $row[$i++], //Student ID
                'column_d' => $row[$i++], //Student Grade
                'column_e' => $row[$i++], //Academic Year
                'column_f' => $row[$i++], //School
                'column_g' => $row[$i++], //Enrolled
                'column_h' => $row[$i++], //District State ID
                'column_i' => $row[$i++], //Account State ID
                'column_j' => $row[$i++], //School State ID
                'column_k' => $row[$i++], //Student State ID
                'column_l' => $row[$i++], //User Name
                'column_m' => $row[$i++], //Sex
                'column_n' => $row[$i++], //Hispanic or Latino
                'column_o' => $row[$i++], //Race
                'column_p' => $row[$i++], //English Language Learner
                'column_q' => $row[$i++], //Special Education
                'column_r' => $row[$i++], //Economically Disadvantaged
                'column_s' => $row[$i++], //Migrant
                'column_t' => $row[$i++], //Class(es)
                'column_u' => $row[$i++], //Class Teacher(s)
                'column_v' => $row[$i++], //Report Group(s)
                'column_w' => $row[$i++], //Start Date
                'column_x' => $row[$i++], //Completion Date
                'column_y' => $row[$i++], //Baseline Diagnostic (Y/N)
                'column_z' => $row[$i++], //Most Recent Diagnostic YTD (Y/N)
                'column_aa' => $row[$i++], //Duration (min)
                'column_ab' => $row[$i++], //Rush Flag
                'column_ac' => $row[$i++], //Overall Scale Score
                'column_ad' => $row[$i++], //Overall Placement
                'column_ae' => $row[$i++], //Overall Relative Placement
                'column_af' => $row[$i++], //Percentile
                'column_ag' => $row[$i++], //Grouping
                'column_ah' => $row[$i++], //Lexile Measure
                'column_ai' => $row[$i++], //Lexile Range
                'column_aj' => $row[$i++], //Phonological Awareness Scale Score
                'column_ak' => $row[$i++], //Phonological Awareness Placement
                'column_al' => $row[$i++], //Phonological Awareness Relative Placement
                'column_am' => $row[$i++], //Phonics Scale Score
                'column_an' => $row[$i++], //Phonics Placement
                'column_ao' => $row[$i++], //Phonics Relative Placement
                'column_ap' => $row[$i++], //High-Frequency Words Scale Score
                'column_aq' => $row[$i++], //High-Frequency Words Placement
                'column_ar' => $row[$i++], //High-Frequency Words Relative Placement
                'column_as' => $row[$i++], //Vocabulary Scale Score
                'column_at' => $row[$i++], //Vocabulary Placement
                'column_au' => $row[$i++], //Vocabulary Relative Placement
                'column_av' => $row[$i++], //Comprehension: Overall Scale Score
                'column_aw' => $row[$i++], //Comprehension: Overall Placement
                'column_ax' => $row[$i++], //Comprehension: Overall Relative Placement
                'column_ay' => $row[$i++], //Comprehension: Literature Scale Score
                'column_az' => $row[$i++], //Comprehension: Literature Placement
                'column_ba' => $row[$i++], //Comprehension: Literature Relative Placement
                'column_bb' => $row[$i++], //Comprehension: Informational Text Scale Score
                'column_bc' => $row[$i++], //Comprehension: Informational Text Placement
                'column_bd' => $row[$i++], //Comprehension: Informational Text Relative Placement
                'column_be' => $row[$i++], //Diagnostic Gain
                'column_bf' => $row[$i++], //Annual Typical Growth Measure
                'column_bg' => $row[$i++], //Annual Stretch Growth Measure
                'column_bh' => $row[$i++], //Percent Progress to Annual Typical Growth (%)
                'column_bi' => $row[$i++], //Percent Progress to Annual Stretch Growth (%)
                'column_bj' => $row[$i++], //Mid On Grade Level Scale Score
                'column_bk' => $row[$i++], //Reading Difficulty Indicator (Y/N)
                'column_bl' => $row[$i++], //504 Plan
                'column_bm' => $row[$i++], //English Language Acquisition
                'column_bn' => $row[$i++], //Foster Youth
                'column_bo' => $row[$i++], //Gifted and Talented (GATE)
                'column_bp' => $row[$i++], //Homeless Youth
                'column_bq' => $row[$i++], //Student with Disabilities
                'column_br' => $row[$i++], //Transitional Kindergarten

            ];
            IReadyReadingBOY::create($data);
            $inserts++;
        }
        $table = EasyCBMFall::getTableName();
        $this->reprocessTeacherStudentForATable($table,$cycle);
        return $inserts;
    }
    protected function loadRecords_on_i_ready_reading_eoy_s($rows,Cycle $cycle) {
        IReadyReadingEOY::removeRecordsOnCurrentCycle($cycle);
        $inserts = 0;
        foreach ($rows as $row) {
            if (getenv("APP_ENV") == "PROD" || getenv("IS_TESTING")=="Y") {
                $row[0] = encrypt($row[0]); //HIPPA & ERPA
                $row[1] = encrypt($row[1]); //HIPPA & ERPA
                //$row[2] = encrypt($row[2]); //HIPPA & ERPA
            }
            $i = 0;
            $data = [
                'created_by' => Auth::id(), //created_by
                'student_id' => $row[2], //student_id
                'cycle_id' => $cycle->id, //
                'column_a' => $row[$i++], //Last Name
                'column_b' => $row[$i++], //First Name
                'column_c' => $row[$i++], //student_id
                'column_d' => $row[$i++], //Enrolled
                'column_e' => $row[$i++], //Student Grade
                'column_f' => $row[$i++], //Academic Year
                'column_g' => $row[$i++], //School
                'column_h' => $row[$i++], //Subject
                'column_i' => $row[$i++], //User Name
                'column_j' => $row[$i++], //Sex
                'column_k' => $row[$i++], //Hispanic or Latino
                'column_l' => $row[$i++], //Race
                'column_m' => $row[$i++], //English Language Learner
                'column_n' => $row[$i++], //Special Education
                'column_o' => $row[$i++], //Economically Disadvantaged
                'column_p' => $row[$i++], //Migrant
                'column_q' => $row[$i++], //Class(es)
                'column_r' => $row[$i++], //Class Teacher(s)
                'column_s' => $row[$i++], //Report Group(s)
                'column_t' => $row[$i++], //Number of Completed Diagnostics during the time frame
                'column_u' => $row[$i++], //Annual Typical Growth Measure
                'column_v' => $row[$i++], //Annual Stretch Growth Measure
                'column_w' => $row[$i++], //Diagnostic Gain (Note: negative gains=zero)
                'column_x' => $row[$i++], //Diagnostic: Start Date (Most Recent)
                'column_y' => $row[$i++], //Diagnostic: Completion Date (Most Recent)
                'column_z' => $row[$i++], //Diagnostic: Time on Task (min) (Most Recent)
                'column_aa' => $row[$i++], //Diagnostic: Rush Flag (Most Recent)
                'column_ab' => $row[$i++], //Diagnostic: Overall Scale Score (Most Recent)
                'column_ac' => $row[$i++], //Diagnostic: Overall Placement (Most Recent)
                'column_ad' => $row[$i++], //Diagnostic: Percentile (Most Recent)
                'column_ae' => $row[$i++], //Diagnostic: Overall Relative Placement (Most Recent)
                'column_af' => $row[$i++], //Diagnostic: Tier (Most Recent)
                'column_ag' => $row[$i++], //Diagnostic: Lexile Measure (Most Recent)
                'column_ah' => $row[$i++], //Diagnostic: Lexile Range (Most Recent)
                'column_ai' => $row[$i++], //Diagnostic: Grouping (Most Recent)
                'column_aj' => $row[$i++], //Diagnostic: Start Date (1)
                'column_ak' => $row[$i++], //Diagnostic: Completion Date (1)
                'column_al' => $row[$i++], //Diagnostic: Time on Task (min) (1)
                'column_am' => $row[$i++], //Diagnostic: Rush Flag (1)
                'column_an' => $row[$i++], //Diagnostic: Overall Scale Score (1)
                'column_ao' => $row[$i++], //Diagnostic: Overall Placement (1)
                'column_ap' => $row[$i++], //Diagnostic: Percentile (1)
                'column_aq' => $row[$i++], //Diagnostic: Overall Relative Placement (1)
                'column_ar' => $row[$i++], //Diagnostic: Tier (1)
                'column_as' => $row[$i++], //Diagnostic: Start Date (2)
                'column_at' => $row[$i++], //Diagnostic: Completion Date (2)
                'column_au' => $row[$i++], //Diagnostic: Time on Task (min) (2)
                'column_av' => $row[$i++], //Diagnostic: Rush Flag (2)
                'column_aw' => $row[$i++], //Diagnostic: Overall Scale Score (2)
                'column_ax' => $row[$i++], //Diagnostic: Overall Placement (2)
                'column_ay' => $row[$i++], //Diagnostic: Percentile (2)
                'column_az' => $row[$i++], //Diagnostic: Overall Relative Placement (2)
                'column_ba' => $row[$i++], //Diagnostic: Tier (2)
                'column_bb' => $row[$i++], //Diagnostic: Start Date (3)
                'column_bc' => $row[$i++], //Diagnostic: Completion Date (3)
                'column_bd' => $row[$i++], //Diagnostic: Time on Task (min) (3)
                'column_be' => $row[$i++], //Diagnostic: Rush Flag (3)
                'column_bf' => $row[$i++], //Diagnostic: Overall Scale Score (3)
                'column_bg' => $row[$i++], //Diagnostic: Overall Placement (3)
                'column_bh' => $row[$i++], //Diagnostic: Percentile (3)
                'column_bi' => $row[$i++], //Diagnostic: Overall Relative Placement (3)
                'column_bj' => $row[$i++], //Diagnostic: Tier (3)
                'column_bk' => $row[$i++], //Diagnostic: Start Date (4)
                'column_bl' => $row[$i++], //Diagnostic: Completion Date (4)
                'column_bm' => $row[$i++], //Diagnostic: Time on Task (min) (4)
                'column_bn' => $row[$i++], //Diagnostic: Rush Flag (4)
                'column_bo' => $row[$i++], //Diagnostic: Overall Scale Score (4)
                'column_bp' => $row[$i++], //Diagnostic: Overall Placement (4)
                'column_bq' => $row[$i++], //Diagnostic: Percentile (4)
                'column_br' => $row[$i++], //Diagnostic: Overall Relative Placement (4)
                'column_bs' => $row[$i++], //Diagnostic: Tier (4)
                'column_bt' => $row[$i++], //Diagnostic: Start Date (5)
                'column_bu' => $row[$i++], //Diagnostic: Completion Date (5)
                'column_bv' => $row[$i++], //Diagnostic: Time on Task (min) (5)
                'column_bw' => $row[$i++], //Diagnostic: Rush Flag (5)
                'column_bx' => $row[$i++], //Diagnostic: Overall Scale Score (5)
                'column_by' => $row[$i++], //Diagnostic: Overall Placement (5)
                'column_bz' => $row[$i++], //Diagnostic: Percentile (5)
                'column_ca' => $row[$i++], //Diagnostic: Overall Relative Placement (5)
                'column_cb' => $row[$i++], //Diagnostic: Tier (5)
                'column_cc' => $row[$i++], //Instruction: Overall Lessons Passed
                'column_cd' => $row[$i++], //Instruction: Overall Lessons Not Passed
                'column_ce' => $row[$i++], //Instruction: Overall Lessons Completed
                'column_cf' => $row[$i++], //Instruction: Overall Pass Rate (%)
                'column_cg' => $row[$i++], //Instruction: Overall Time on Task (min)

            ];
            IReadyReadingEOY::create($data);
            $inserts++;
        }
        $table = EasyCBMFall::getTableName();
        $this->reprocessTeacherStudentForATable($table,$cycle);
        return $inserts;
    }
    protected function loadRecords_on_i_ready_reading_mid_years($rows,Cycle $cycle) {
        IReadyReadingMidYear::removeRecordsOnCurrentCycle($cycle);
        $inserts = 0;
        foreach ($rows as $row) {
            if (getenv("APP_ENV") == "PROD" || getenv("IS_TESTING")=="Y") {
                $row[0] = encrypt($row[0]); //HIPPA & ERPA
                $row[1] = encrypt($row[1]); //HIPPA & ERPA
                //$row[2] = encrypt($row[2]); //HIPPA & ERPA
            }
            $i = 0;
            $data = [
                'created_by' => Auth::id(), //created_by
                'student_id' => $row[2], //student_id
                'cycle_id' => $cycle->id, //
                'column_a' => $row[$i++], //Last Name
                'column_b' => $row[$i++], //First Name
                'column_c' => $row[$i++], //student_id
                'column_d' => $row[$i++], //Enrolled
                'column_e' => $row[$i++], //Student Grade
                'column_f' => $row[$i++], //Academic Year
                'column_g' => $row[$i++], //School
                'column_h' => $row[$i++], //Subject
                'column_i' => $row[$i++], //User Name
                'column_j' => $row[$i++], //Sex
                'column_k' => $row[$i++], //Hispanic or Latino
                'column_l' => $row[$i++], //Race
                'column_m' => $row[$i++], //English Language Learner
                'column_n' => $row[$i++], //Special Education
                'column_o' => $row[$i++], //Economically Disadvantaged
                'column_p' => $row[$i++], //Migrant
                'column_q' => $row[$i++], //Class(es)
                'column_r' => $row[$i++], //Class Teacher(s)
                'column_s' => $row[$i++], //Report Group(s)
                'column_t' => $row[$i++], //Number of Completed Diagnostics during the time frame
                'column_u' => $row[$i++], //Annual Typical Growth Measure
                'column_v' => $row[$i++], //Annual Stretch Growth Measure
                'column_w' => $row[$i++], //Diagnostic Gain (Note: negative gains=zero)
                'column_x' => $row[$i++], //Diagnostic: Start Date (Most Recent)
                'column_y' => $row[$i++], //Diagnostic: Completion Date (Most Recent)
                'column_z' => $row[$i++], //Diagnostic: Time on Task (min) (Most Recent)
                'column_aa' => $row[$i++], //Diagnostic: Rush Flag (Most Recent)
                'column_ab' => $row[$i++], //Diagnostic: Overall Scale Score (Most Recent)
                'column_ac' => $row[$i++], //Diagnostic: Overall Placement (Most Recent)
                'column_ad' => $row[$i++], //Diagnostic: Percentile (Most Recent)
                'column_ae' => $row[$i++], //Diagnostic: Overall Relative Placement (Most Recent)
                'column_af' => $row[$i++], //Diagnostic: Tier (Most Recent)
                'column_ag' => $row[$i++], //Diagnostic: Lexile Measure (Most Recent)
                'column_ah' => $row[$i++], //Diagnostic: Lexile Range (Most Recent)
                'column_ai' => $row[$i++], //Diagnostic: Grouping (Most Recent)
                'column_aj' => $row[$i++], //Diagnostic: Start Date (1)
                'column_ak' => $row[$i++], //Diagnostic: Completion Date (1)
                'column_al' => $row[$i++], //Diagnostic: Time on Task (min) (1)
                'column_am' => $row[$i++], //Diagnostic: Rush Flag (1)
                'column_an' => $row[$i++], //Diagnostic: Overall Scale Score (1)
                'column_ao' => $row[$i++], //Diagnostic: Overall Placement (1)
                'column_ap' => $row[$i++], //Diagnostic: Percentile (1)
                'column_aq' => $row[$i++], //Diagnostic: Overall Relative Placement (1)
                'column_ar' => $row[$i++], //Diagnostic: Tier (1)
                'column_as' => $row[$i++], //Diagnostic: Start Date (2)
                'column_at' => $row[$i++], //Diagnostic: Completion Date (2)
                'column_au' => $row[$i++], //Diagnostic: Time on Task (min) (2)
                'column_av' => $row[$i++], //Diagnostic: Rush Flag (2)
                'column_aw' => $row[$i++], //Diagnostic: Overall Scale Score (2)
                'column_ax' => $row[$i++], //Diagnostic: Overall Placement (2)
                'column_ay' => $row[$i++], //Diagnostic: Percentile (2)
                'column_az' => $row[$i++], //Diagnostic: Overall Relative Placement (2)
                'column_ba' => $row[$i++], //Diagnostic: Tier (2)
                'column_bb' => $row[$i++], //Diagnostic: Start Date (3)
                'column_bc' => $row[$i++], //Diagnostic: Completion Date (3)
                'column_bd' => $row[$i++], //Diagnostic: Time on Task (min) (3)
                'column_be' => $row[$i++], //Diagnostic: Rush Flag (3)
                'column_bf' => $row[$i++], //Diagnostic: Overall Scale Score (3)
                'column_bg' => $row[$i++], //Diagnostic: Overall Placement (3)
                'column_bh' => $row[$i++], //Diagnostic: Percentile (3)
                'column_bi' => $row[$i++], //Diagnostic: Overall Relative Placement (3)
                'column_bj' => $row[$i++], //Diagnostic: Tier (3)
                'column_bk' => $row[$i++], //Diagnostic: Start Date (4)
                'column_bl' => $row[$i++], //Diagnostic: Completion Date (4)
                'column_bm' => $row[$i++], //Diagnostic: Time on Task (min) (4)
                'column_bn' => $row[$i++], //Diagnostic: Rush Flag (4)
                'column_bo' => $row[$i++], //Diagnostic: Overall Scale Score (4)
                'column_bp' => $row[$i++], //Diagnostic: Overall Placement (4)
                'column_bq' => $row[$i++], //Diagnostic: Percentile (4)
                'column_br' => $row[$i++], //Diagnostic: Overall Relative Placement (4)
                'column_bs' => $row[$i++], //Diagnostic: Tier (4)
                'column_bt' => $row[$i++], //Diagnostic: Start Date (5)
                'column_bu' => $row[$i++], //Diagnostic: Completion Date (5)
                'column_bv' => $row[$i++], //Diagnostic: Time on Task (min) (5)
                'column_bw' => $row[$i++], //Diagnostic: Rush Flag (5)
                'column_bx' => $row[$i++], //Diagnostic: Overall Scale Score (5)
                'column_by' => $row[$i++], //Diagnostic: Overall Placement (5)
                'column_bz' => $row[$i++], //Diagnostic: Percentile (5)
                'column_ca' => $row[$i++], //Diagnostic: Overall Relative Placement (5)
                'column_cb' => $row[$i++], //Diagnostic: Tier (5)
                'column_cc' => $row[$i++], //Instruction: Overall Lessons Passed
                'column_cd' => $row[$i++], //Instruction: Overall Lessons Not Passed
                'column_ce' => $row[$i++], //Instruction: Overall Lessons Completed
                'column_cf' => $row[$i++], //Instruction: Overall Pass Rate (%)
                'column_cg' => $row[$i++], //Instruction: Overall Time on Task (min)

            ];
            IReadyReadingMidYear::create($data);
            $inserts++;
        }
        $table = EasyCBMFall::getTableName();
        $this->reprocessTeacherStudentForATable($table,$cycle);
        return $inserts;
    }
    protected function loadRecords_on_math180_minutes($rows,Cycle $cycle) {
        Math180Minutes::removeRecordsOnCurrentCycle($cycle);
        $inserts = 0;
        foreach ($rows as $row) {
            if (getenv("APP_ENV") == "PROD" || getenv("IS_TESTING")=="Y") {
                $row[0] = encrypt($row[0]); //HIPPA & ERPA
                $row[1] = encrypt($row[1]); //HIPPA & ERPA
                //$row[2] = encrypt($row[2]); //HIPPA & ERPA
            }
            $i = 0;
            $data = [
                'created_by' => Auth::id(), //created_by
                'student_id' => $row[2], //student_id
                'cycle_id' => $cycle->id, //
                'column_a' => $row[$i++], //Student Last Name
                'column_b' => $row[$i++], //Student First Name
                'column_c' => $row[$i++], //SSID
                'column_d' => $row[$i++], //Grade
                'column_e' => $row[$i++], //SIS
                'column_f' => $row[$i++], //Qualifying Subject
                'column_g' => $row[$i++], //Teacher Name
                'column_h' => $row[$i++], //Read 180 Minutes

            ];
            Math180Minutes::create($data);
            $inserts++;
        }
        $table = EasyCBMFall::getTableName();
        $this->reprocessTeacherStudentForATable($table,$cycle);
        return $inserts;
    }
    protected function loadRecords_on_read180_minutes($rows,Cycle $cycle) {
        Read180Minutes::removeRecordsOnCurrentCycle($cycle);
        $inserts = 0;
        foreach ($rows as $row) {
            if (getenv("APP_ENV") == "PROD" || getenv("IS_TESTING")=="Y") {
                $row[0] = encrypt($row[0]); //HIPPA & ERPA
                $row[1] = encrypt($row[1]); //HIPPA & ERPA
                //$row[2] = encrypt($row[2]); //HIPPA & ERPA
            }
            $i = 0;
            $data = [
                'created_by' => Auth::id(), //created_by
                'student_id' => $row[2], //student_id
                'cycle_id' => $cycle->id, //
                'column_a' => $row[$i++], //Student Last Name
                'column_b' => $row[$i++], //Student First Name
                'column_c' => $row[$i++], //SSID
                'column_d' => $row[$i++], //Grade
                'column_e' => $row[$i++], //SIS
                'column_f' => $row[$i++], //Qualifying Subject
                'column_g' => $row[$i++], //Teacher Name
                'column_h' => $row[$i++], //Read 180 Minutes
            ];
            Read180Minutes::create($data);
            $inserts++;
        }
        $table = EasyCBMFall::getTableName();
        $this->reprocessTeacherStudentForATable($table,$cycle);
        return $inserts;
    }
    protected function loadRecords_on_sheet15s($rows,Cycle $cycle) {
        Sheet15::removeRecordsOnCurrentCycle($cycle);
        $inserts = 0;
        foreach ($rows as $row) {
            if (getenv("APP_ENV") == "PROD" || getenv("IS_TESTING")=="Y") {
                $row[0] = encrypt($row[0]); //HIPPA & ERPA
                $row[1] = encrypt($row[1]); //HIPPA & ERPA
                //$row[2] = encrypt($row[2]); //HIPPA & ERPA
            }
            $i = 0;
            $data = [
                'created_by' => Auth::id(), //created_by
                'student_id' => 0, //student_id
                'cycle_id' => $cycle->id, //
                'column_a' => $row[$i++], //Student Last Name
                'column_b' => $row[$i++], //Student First Name
                'column_c' => $row[$i++], //Teacher
                'column_d' => $row[$i++], //Report
            ];
            Sheet15::create($data);
            $inserts++;
        }
        $table = EasyCBMFall::getTableName();
        $this->reprocessTeacherStudentForATable($table,$cycle);
        return $inserts;
    }
    protected function loadRecords_on_star_eoy_maths($rows,Cycle $cycle) {
        StarEOYMath::removeRecordsOnCurrentCycle($cycle);
        $inserts = 0;
        foreach ($rows as $row) {
            if (getenv("APP_ENV") == "PROD" || getenv("IS_TESTING")=="Y") {
                $row[1] = encrypt($row[1]); //HIPPA & ERPA
            }
            $i = 0;
            $data = [
                'created_by' => Auth::id(), //created_by
                'student_id' => 0, //student_id
                'cycle_id' => $cycle->id, //
                'column_a' => $row[$i++], //Grade
                'column_b' => $row[$i++], //Student
                'column_c' => $row[$i++], //Assignment Type
                'column_d' => $row[$i++], //Growth Proficiency Category
                'column_e' => $row[$i++], //SGP (Expectation=50)
                'column_f' => $row[$i++], //Test 1 Test Type
                'column_g' => $row[$i++], //Test 1 Test Date
                'column_h' => $row[$i++], //Test 1 Test Duration
                'column_i' => $row[$i++], //Test 1 SS
                'column_j' => $row[$i++], //Test 1 Benchmark Category
                'column_k' => $row[$i++], //Test 1 PR
                'column_l' => $row[$i++], //Test 1 NCE
                'column_m' => $row[$i++], //Test 2 Test Type
                'column_n' => $row[$i++], //Test 2 Test Date
                'column_o' => $row[$i++], //Test 2 Test Duration
                'column_p' => $row[$i++], //Test 2 SS
                'column_q' => $row[$i++], //Test 2 Benchmark Category
                'column_r' => $row[$i++], //Test 2 PR
                'column_s' => $row[$i++], //Test 2 NCE
                'column_t' => $row[$i++], //Test 3 Test Type
                'column_u' => $row[$i++], //Test 3 Test Date
                'column_v' => $row[$i++], //Test 3 Test Duration
                'column_w' => $row[$i++], //Test 3 SS
                'column_x' => $row[$i++], //Test 3 Benchmark Category
                'column_y' => $row[$i++], //Test 3 PR
                'column_z' => $row[$i++], //Test 3 NCE
                'column_aa' => $row[$i++], //Latest Change in Score
                'column_ab' => $row[$i++], //Latest Change in PR
                'column_ac' => $row[$i++], //Latest Change in NCE
                'column_ad' => $row[$i], //student id
                'student_id' => $row[$i], //student_id
            ];
            StarEOYMath::create($data);
            $inserts++;
        }
        $table = EasyCBMFall::getTableName();
        $this->reprocessTeacherStudentForATable($table,$cycle);
        return $inserts;
    }
    protected function loadRecords_on_star_eoy_readings($rows,Cycle $cycle) {
        StarEOYReading::removeRecordsOnCurrentCycle($cycle);
        $inserts = 0;
        foreach ($rows as $row) {
            if (getenv("APP_ENV") == "PROD" || getenv("IS_TESTING")=="Y") {
                $row[1] = encrypt($row[1]); //HIPPA & ERPA
            }
            $i = 0;
            $data = [
                'created_by' => Auth::id(), //created_by
                'student_id' => 0, //student_id
                'cycle_id' => $cycle->id, //
                'column_a' => $row[$i++], //Grade
                'column_b' => $row[$i++], //Student
                'column_c' => $row[$i++], //Assignment Type
                'column_d' => $row[$i++], //Growth Proficiency Category
                'column_e' => $row[$i++], //SGP (Expectation=50)
                'column_f' => $row[$i++], //Test 1 Test Type
                'column_g' => $row[$i++], //Test 1 Test Date
                'column_h' => $row[$i++], //Test 1 Test Duration
                'column_i' => $row[$i++], //Test 1 SS
                'column_j' => $row[$i++], //Test 1 Benchmark Category
                'column_k' => $row[$i++], //Test 1 PR
                'column_l' => $row[$i++], //Test 1 NCE
                'column_m' => $row[$i++], //Test 1 IRL
                'column_n' => $row[$i++], //Test 1 ZPD
                'column_o' => $row[$i++], //Test 1 Est. ORF
                'column_p' => $row[$i++], //Test 2 Test Type
                'column_q' => $row[$i++], //Test 2 Test Date
                'column_r' => $row[$i++], //Test 2 Test Duration
                'column_s' => $row[$i++], //Test 2 SS
                'column_t' => $row[$i++], //Test 2 Benchmark Category
                'column_u' => $row[$i++], //Test 2 PR
                'column_v' => $row[$i++], //Test 2 NCE
                'column_w' => $row[$i++], //Test 2 IRL
                'column_x' => $row[$i++], //Test 2 ZPD
                'column_y' => $row[$i++], //Test 2 Est. ORF
                'column_z' => $row[$i++], //Latest Change in Score
                'column_aa' => $row[$i++], //Latest Change in PR
                'column_ab' => $row[$i++], //Latest Change in NCE
                'column_ac' => $row[$i++], //Latest Change in IRL
                'column_ad' => $row[$i++], //Latest Change in Est. ORF
                'column_ae' => $row[$i], //student id
                'student_id' => $row[$i], //student_id
            ];
            StarEOYReading::create($data);
            $inserts++;
        }
        $table = EasyCBMFall::getTableName();
        $this->reprocessTeacherStudentForATable($table,$cycle);
        return $inserts;
    }
    protected function loadRecords_on_star_fall_maths($rows,Cycle $cycle) {
        StarFallMath::removeRecordsOnCurrentCycle($cycle);
        $inserts = 0;
        foreach ($rows as $row) {
            if (getenv("APP_ENV") == "PROD" || getenv("IS_TESTING")=="Y") {
                $row[1] = encrypt($row[1]); //HIPPA & ERPA
                //$row[29] = encrypt($row[29]); //HIPPA & ERPA
            }
            $i = 0;
            $data = [
                'created_by' => Auth::id(), //created_by
                'cycle_id' => $cycle->id, //
                'column_a' => $row[$i++], //Grade
                'column_b' => $row[$i++], //Student
                'column_c' => $row[$i++], //Assignment Type
                'column_d' => $row[$i++], //Growth Proficiency Category
                'column_e' => $row[$i++], //SGP (Expectation=50)
                'column_f' => $row[$i++], //Test 1 Test Type
                'column_g' => $row[$i++], //Test 1 Test Date
                'column_h' => $row[$i++], //Test 1 Test Duration
                'column_i' => $row[$i++], //Test 1 SS
                'column_j' => $row[$i++], //Test 1 Benchmark Category
                'column_k' => $row[$i++], //Test 1 PR
                'column_l' => $row[$i++], //Test 1 NCE
                'column_m' => $row[$i++], //Test 2 Test Type
                'column_n' => $row[$i++], //Test 2 Test Date
                'column_o' => $row[$i++], //Test 2 Test Duration
                'column_p' => $row[$i++], //Test 2 SS
                'column_q' => $row[$i++], //Test 2 Benchmark Category
                'column_r' => $row[$i++], //Test 2 PR
                'column_s' => $row[$i++], //Test 2 NCE
                'column_t' => $row[$i++], //Test 3 Test Type
                'column_u' => $row[$i++], //Test 3 Test Date
                'column_v' => $row[$i++], //Test 3 Test Duration
                'column_w' => $row[$i++], //Test 3 SS
                'column_x' => $row[$i++], //Test 3 Benchmark Category
                'column_y' => $row[$i++], //Test 3 PR
                'column_z' => $row[$i++], //Test 3 NCE
                'column_aa' => $row[$i++], //Latest Change in Score
                'column_ab' => $row[$i++], //Latest Change in PR
                'column_ac' => $row[$i++], //Latest Change in NCE
                'column_ad' => $row[$i], //Student Id
                'student_id' => $row[$i], //student_id
            ];
            StarFallMath::create($data);
            $inserts++;
        }
        $table = EasyCBMFall::getTableName();
        $this->reprocessTeacherStudentForATable($table,$cycle);
    }

    protected function loadRecords_on_star_fall_readings($rows,Cycle $cycle) {
        StarFallReading::removeRecordsOnCurrentCycle($cycle);
        $inserts = 0;
        foreach ($rows as $row) {
            if (getenv("APP_ENV") == "PROD" || getenv("IS_TESTING")=="Y") {
                $row[1] = encrypt($row[1]); //HIPPA & ERPA
            }
            $i = 0;
            $data = [
                'created_by' => Auth::id(), //created_by

                'cycle_id' => $cycle->id, //
                'column_a' => $row[$i++], //Grade
                'column_b' => $row[$i++], //Student
                'column_c' => $row[$i++], //Assignment Type
                'column_d' => $row[$i++], //Growth Proficiency Category
                'column_e' => $row[$i++], //SGP (Expectation=50)
                'column_f' => $row[$i++], //Test 1 Test Type
                'column_g' => $row[$i++], //Test 1 Test Date
                'column_h' => $row[$i++], //Test 1 Test Duration
                'column_i' => $row[$i++], //Test 1 SS
                'column_j' => $row[$i++], //Test 1 Benchmark Category
                'column_k' => $row[$i++], //Test 1 PR
                'column_l' => $row[$i++], //Test 1 NCE
                'column_m' => $row[$i++], //Test 1 IRL
                'column_n' => $row[$i++], //Test 1 ZPD
                'column_o' => $row[$i++], //Test 1 Est. ORF
                'column_p' => $row[$i++], //Test 2 Test Type
                'column_q' => $row[$i++], //Test 2 Test Date
                'column_r' => $row[$i++], //Test 2 Test Duration
                'column_s' => $row[$i++], //Test 2 SS
                'column_t' => $row[$i++], //Test 2 Benchmark Category
                'column_u' => $row[$i++], //Test 2 PR
                'column_v' => $row[$i++], //Test 2 NCE
                'column_w' => $row[$i++], //Test 2 IRL
                'column_x' => $row[$i++], //Test 2 ZPD
                'column_y' => $row[$i++], //Test 2 Est. ORF
                'column_z' => $row[$i++], //Latest Change in Score
                'column_aa' => $row[$i++], //Latest Change in PR
                'column_ab' => $row[$i++], //Latest Change in NCE
                'column_ac' => $row[$i++], //Latest Change in IRL
                'column_ad' => $row[$i++], //Latest Change in Est. ORF
                'column_ae' => $row[$i], //Student ID
                'student_id' => $row[$i], //student_id
            ];
            StarFallReading::create($data);
            $inserts++;
        }
        $table = EasyCBMFall::getTableName();
        $this->reprocessTeacherStudentForATable($table,$cycle);
        return $inserts;
    }
    protected function loadRecords_on_star_mid_year_maths($rows,Cycle $cycle) {
        StarMidYearMath::removeRecordsOnCurrentCycle($cycle);
        $inserts = 0;
        foreach ($rows as $row) {
            if (getenv("APP_ENV") == "PROD" || getenv("IS_TESTING")=="Y") {
                $row[1] = encrypt($row[1]); //HIPPA & ERPA
            }
            $i = 0;
            $data = [
                'created_by' => Auth::id(), //created_by

                'cycle_id' => $cycle->id, //
                'column_a' => $row[$i++], //Grade
                'column_b' => $row[$i++], //Student
                'column_c' => $row[$i++], //Assignment Type
                'column_d' => $row[$i++], //Growth Proficiency Category
                'column_e' => $row[$i++], //SGP (Expectation=50)
                'column_f' => $row[$i++], //Test 1 Test Type
                'column_g' => $row[$i++], //Test 1 Test Date
                'column_h' => $row[$i++], //Test 1 Test Duration
                'column_i' => $row[$i++], //Test 1 SS
                'column_j' => $row[$i++], //Test 1 Benchmark Category
                'column_k' => $row[$i++], //Test 1 PR
                'column_l' => $row[$i++], //Test 1 NCE
                'column_m' => $row[$i++], //Test 2 Test Type
                'column_n' => $row[$i++], //Test 2 Test Date
                'column_o' => $row[$i++], //Test 2 Test Duration
                'column_p' => $row[$i++], //Test 2 SS
                'column_q' => $row[$i++], //Test 2 Benchmark Category
                'column_r' => $row[$i++], //Test 2 PR
                'column_s' => $row[$i++], //Test 2 NCE
                'column_t' => $row[$i++], //Test 3 Test Type
                'column_u' => $row[$i++], //Test 3 Test Date
                'column_v' => $row[$i++], //Test 3 Test Duration
                'column_w' => $row[$i++], //Test 3 SS
                'column_x' => $row[$i++], //Test 3 Benchmark Category
                'column_y' => $row[$i++], //Test 3 PR
                'column_z' => $row[$i++], //Test 3 NCE
                'column_aa' => $row[$i++], //Latest Change in Score
                'column_ab' => $row[$i++], //Latest Change in PR
                'column_ac' => $row[$i++], //Latest Change in NCE
                'column_ad' => $row[$i], //student id
                'student_id' => $row[$i], //student_id
            ];
            StarMidYearMath::create($data);
            $inserts++;
        }
        $table = EasyCBMFall::getTableName();
        $this->reprocessTeacherStudentForATable($table,$cycle);
        return $inserts;
    }
    protected function loadRecords_on_star_mid_year_readings($rows,Cycle $cycle) {
        StarMidYearReading::removeRecordsOnCurrentCycle($cycle);
        $inserts = 0;
        foreach ($rows as $row) {
            if (getenv("APP_ENV") == "PROD" || getenv("IS_TESTING")=="Y") {
                $row[1] = encrypt($row[1]); //HIPPA & ERPA
            }
            $i = 0;
            $data = [
                'created_by' => Auth::id(), //created_by
                'student_id' => 0, //student_id
                'cycle_id' => $cycle->id, //
                'column_a' => $row[$i++], //Grade
                'column_b' => $row[$i++], //Student
                'column_c' => $row[$i++], //Assignment Type
                'column_d' => $row[$i++], //Growth Proficiency Category
                'column_e' => $row[$i++], //SGP (Expectation=50)
                'column_f' => $row[$i++], //Test 1 Test Type
                'column_g' => $row[$i++], //Test 1 Test Date
                'column_h' => $row[$i++], //Test 1 Test Duration
                'column_i' => $row[$i++], //Test 1 SS
                'column_j' => $row[$i++], //Test 1 Benchmark Category
                'column_k' => $row[$i++], //Test 1 PR
                'column_l' => $row[$i++], //Test 1 NCE
                'column_m' => $row[$i++], //Test 1 IRL
                'column_n' => $row[$i++], //Test 1 ZPD
                'column_o' => $row[$i++], //Test 1 Est. ORF
                'column_p' => $row[$i++], //Test 2 Test Type
                'column_q' => $row[$i++], //Test 2 Test Date
                'column_r' => $row[$i++], //Test 2 Test Duration
                'column_s' => $row[$i++], //Test 2 SS
                'column_t' => $row[$i++], //Test 2 Benchmark Category
                'column_u' => $row[$i++], //Test 2 PR
                'column_v' => $row[$i++], //Test 2 NCE
                'column_w' => $row[$i++], //Test 2 IRL
                'column_x' => $row[$i++], //Test 2 ZPD
                'column_y' => $row[$i++], //Test 2 Est. ORF
                'column_z' => $row[$i++], //Latest Change in Score
                'column_aa' => $row[$i++], //Latest Change in PR
                'column_ab' => $row[$i++], //Latest Change in NCE
                'column_ac' => $row[$i++], //Latest Change in IRL
                'column_ad' => $row[$i++], //Latest Change in Est. ORF
                'column_ae' => $row[$i], //Student id
                'student_id' => $row[$i], //student_id
            ];
            StarMidYearReading::create($data);
            $inserts++;
        }
        $table = EasyCBMFall::getTableName();
        $this->reprocessTeacherStudentForATable($table,$cycle);
        return $inserts;
    }
    protected function loadRecords_on_student_lists($rows,Cycle $cycle) {
        StudentList::removeRecordsOnCurrentCycle($cycle);
        $inserts = 0;
        foreach ($rows as $row) {
            if (getenv("APP_ENV") == "PROD" || getenv("IS_TESTING")=="Y") {
                $row[0] = encrypt($row[0]); //HIPPA & ERPA
                $row[1] = encrypt($row[1]); //HIPPA & ERPA
                //$row[2] = encrypt($row[2]); //HIPPA & ERPA
            }
            $i = 0;
            $data = [
                'created_by' => Auth::id(), //created_by
                'student_id' => $row[2], //student_id
                'cycle_id' => $cycle->id, //
                'column_a' => $row[$i++], //Student Last Name
                'column_b' => $row[$i++], //Student First Name
                'column_c' => $row[$i++], //SSID
                'column_d' => $row[$i++], //Grade
                'column_e' => $row[$i++], //SIS
                'column_f' => $row[$i++], //Qualifying Subject
                'column_g' => $row[$i++], //Teacher Name
                'column_h' => $row[$i++], //Diagnostic Placement
                'column_i' => $row[$i++], //Qualified for Intervention
                'column_j' => $row[$i++], //Recommended Program
                'column_k' => $row[$i++], //Student School Email
                'column_l' => $row[$i++], //SPED Y/N
                'column_m' => $row[$i++], //SAI Teacher
                'column_n' => $row[$i++], //Easycbm Fall Assessment Score
                'column_o' => $row[$i++], //Intervention selection
                'column_p' => $row[$i++], //6-8th Grade Only                   PAPER REQUEST
                'column_q' => $row[$i++], //iReady mid year Relative Placement
                'column_r' => $row[$i++], //Growth iReady
                'column_s' => $row[$i++], //Easycbm Spring Assessment Score (add as comment)
                'column_t' => $row[$i++], //iReady Post Test Relative Placement
                'column_u' => $row[$i++], //Growth iReady
                'column_v' => $row[$i++], //Easycbm Fall Assessment Point/Percent
                'column_w' => $row[$i++], //Easycbm Winter Assessment Point/Percent
                'column_x' => $row[$i++], //Easycbm Spring Assessment Point/Percent
                'column_y' => $row[$i++], //Growth Easycbm points/percent
                'column_z' => $row[$i++], //Class info link
                'column_aa' => $row[$i++], //Notes
            ];
            StudentList::create($data);
            $inserts++;
        }
        $table = EasyCBMFall::getTableName();
        $this->reprocessTeacherStudentForATable($table,$cycle);
        return $inserts;
    }
    protected function loadRecords_on_trans_math_minutes($rows,Cycle $cycle) {
        TransMathMinutes::removeRecordsOnCurrentCycle($cycle);
        $inserts = 0;
        foreach ($rows as $row) {
            if (getenv("APP_ENV") == "PROD" || getenv("IS_TESTING")=="Y") {
                $row[0] = encrypt($row[0]); //HIPPA & ERPA
                $row[1] = encrypt($row[1]); //HIPPA & ERPA
                //$row[2] = encrypt($row[2]); //HIPPA & ERPA
            }
            $i = 0;
            $data = [
                'created_by' => Auth::id(), //created_by
                'student_id' => $row[2], //student_id
                'cycle_id' => $cycle->id, //
                'column_a' => $row[$i++], //Student Last Name
                'column_b' => $row[$i++], //Student First Name
                'column_c' => $row[$i++], //SSID
                'column_d' => $row[$i++], //Grade
                'column_e' => $row[$i++], //SIS
                'column_f' => $row[$i++], //Qualifying Subject
                'column_g' => $row[$i++], //Teacher Name
                'column_h' => $row[$i++], //VMATH Minutes
            ];
            TransMathMinutes::create($data);
            $inserts++;
        }
        $table = EasyCBMFall::getTableName();
        $this->reprocessTeacherStudentForATable($table,$cycle);
        return $inserts;
    }

    protected function loadRecords_on_v_math_minutes($rows,Cycle $cycle) {
        VMathMinutes::removeRecordsOnCurrentCycle($cycle);
        $inserts = 0;
        foreach ($rows as $row) {
            if (getenv("APP_ENV") == "PROD" || getenv("IS_TESTING")=="Y") {
                $row[0] = encrypt($row[0]); //HIPPA & ERPA
                $row[1] = encrypt($row[1]); //HIPPA & ERPA
                //$row[2] = encrypt($row[2]); //HIPPA & ERPA
            }
            $i = 0;
            $data = [
                'created_by' => Auth::id(), //created_by
                'student_id' => $row[2], //student_id
                'cycle_id' => $cycle->id, //scycle_id
                'column_a' => $row[$i++], //Student Last Name
                'column_b' => $row[$i++], //Student First Name
                'column_c' => $row[$i++], //SSID
                'column_d' => $row[$i++], //Grade
                'column_e' => $row[$i++], //SIS
                'column_f' => $row[$i++], //Qualifying Subject
                'column_g' => $row[$i++], //Teacher Name
                'column_h' => $row[$i++], //VMATH Minutes
            ];
            VMathMinutes::create($data);
            $inserts++;
        }
        $table = EasyCBMFall::getTableName();
        $this->reprocessTeacherStudentForATable($table,$cycle);
        return $inserts;
    }

    protected function loadRecords_on_i_ready_reading_minutes($rows,Cycle $cycle) {
        IReadyReadingMinutes::removeRecordsOnCurrentCycle($cycle);
        $inserts = 0;
        foreach ($rows as $row) {
            if (getenv("APP_ENV") == "PROD" || getenv("IS_TESTING")=="Y") {
                $row[0] = encrypt($row[0]); //HIPPA & ERPA
                $row[1] = encrypt($row[1]); //HIPPA & ERPA
                //$row[2] = encrypt($row[2]); //HIPPA & ERPA
            }
            $i = 0;
            $data = [
                'created_by' => Auth::id(), //created_by
                'student_id' => $row[2], //student_id
                'cycle_id' => $cycle->id, //scycle_id
                'column_a' => $row[$i++], //Last Name
                'column_b' => $row[$i++], //First Name
                'column_c' => $row[$i++], //Student ID
                'column_d' => $row[$i++], //Student Grade
                'column_e' => $row[$i++], //Academic Year
                'column_f' => $row[$i++], //School
                'column_g' => $row[$i++], //Subject
                'column_h' => $row[$i++], //Enrolled
                'column_i' => $row[$i++], //User Name
                'column_j' => $row[$i++], //Sex
                'column_k' => $row[$i++], //Hispanic or Latino
                'column_l' => $row[$i++], //Race
                'column_m' => $row[$i++], //English Language Learner
                'column_n' => $row[$i++], //Special Education
                'column_o' => $row[$i++], //Economically Disadvantaged
                'column_p' => $row[$i++], //Migrant
                'column_q' => $row[$i++], //Class(es)
                'column_r' => $row[$i++], //Class Teacher(s)
                'column_s' => $row[$i++], //Report Group(s)
                'column_t' => $row[$i++], //First Lesson Completion Date
                'column_u' => $row[$i++], //Most Recent Lesson Completion Date
                'column_v' => $row[$i++], //Year-to-Date Overall Time on Task (min)
                'column_w' => $row[$i++], //Year-to-Date Overall Lessons Passed
                'column_x' => $row[$i++], //Year-to-Date Overall Lessons Completed
                'column_y' => $row[$i++], //Year-to-Date Overall % Lessons Passed
                'column_z' => $row[$i++], //Year-to-Date Phonological Awareness Time on Task (min)
                'column_aa' => $row[$i++], //Year-to-Date Phonological Awareness Lessons Passed
                'column_ab' => $row[$i++], //Year-to-Date Phonological Awareness Lessons Completed
                'column_ac' => $row[$i++], //Year-to-Date Phonological Awareness % Lessons Passed
                'column_ad' => $row[$i++], //Year-to-Date Phonics Time on Task (min)
                'column_ae' => $row[$i++], //Year-to-Date Phonics Lessons Passed
                'column_af' => $row[$i++], //Year-to-Date Phonics Lessons Completed
                'column_ag' => $row[$i++], //Year-to-Date Phonics % Lessons Passed
                'column_ah' => $row[$i++], //Year-to-Date High-Frequency Words Time on Task (min)
                'column_ai' => $row[$i++], //Year-to-Date High-Frequency Words Lessons Passed
                'column_aj' => $row[$i++], //Year-to-Date High-Frequency Words Lessons Completed
                'column_ak' => $row[$i++], //Year-to-Date High-Frequency Words % Lessons Passed
                'column_al' => $row[$i++], //Year-to-Date Vocabulary Time on Task (min)
                'column_am' => $row[$i++], //Year-to-Date Vocabulary Lessons Passed
                'column_an' => $row[$i++], //Year-to-Date Vocabulary Lessons Completed
                'column_ao' => $row[$i++], //Year-to-Date Vocabulary % Lessons Passed
                'column_ap' => $row[$i++], //Year-to-Date Comprehension Time on Task (min)
                'column_aq' => $row[$i++], //Year-to-Date Comprehension Lessons Passed
                'column_ar' => $row[$i++], //Year-to-Date Comprehension Lessons Completed
                'column_as' => $row[$i++], //Year-to-Date Comprehension % Lessons Passed
                'column_at' => $row[$i++], //Year-to-Date Comprehension: Close Reading Time on Task (min)
                'column_au' => $row[$i++], //Year-to-Date Comprehension: Close Reading Lessons Passed
                'column_av' => $row[$i++], //Year-to-Date Comprehension: Close Reading Lessons Completed
                'column_aw' => $row[$i++], //Year-to-Date Comprehension: Close Reading % Lessons Passed


            ];
            IReadyReadingMinutes::create($data);
            $inserts++;
        }
        $table = EasyCBMFall::getTableName();
        $this->reprocessTeacherStudentForATable($table,$cycle);
        return $inserts;
    }
    protected function loadRecords_on_i_ready_math_minutes($rows,Cycle $cycle) {
        IReadyMathMinutes::removeRecordsOnCurrentCycle($cycle);
        $inserts = 0;
        foreach ($rows as $row) {
            if (getenv("APP_ENV") == "PROD" || getenv("IS_TESTING")=="Y") {
                $row[0] = encrypt($row[0]); //HIPPA & ERPA
                $row[1] = encrypt($row[1]); //HIPPA & ERPA
                //$row[2] = encrypt($row[2]); //HIPPA & ERPA
            }
            $i = 0;
            $data = [
                'created_by' => Auth::id(), //created_by
                'student_id' => $row[2], //student_id
                'cycle_id' => $cycle->id, //scycle_id
                'column_a' => $row[$i++], //Last Name
                'column_b' => $row[$i++], //First Name
                'column_c' => $row[$i++], //Student ID
                'column_d' => $row[$i++], //Student Grade
                'column_e' => $row[$i++], //Academic Year
                'column_f' => $row[$i++], //School
                'column_g' => $row[$i++], //Subject
                'column_h' => $row[$i++], //Enrolled
                'column_i' => $row[$i++], //User Name
                'column_j' => $row[$i++], //Sex
                'column_k' => $row[$i++], //Hispanic or Latino
                'column_l' => $row[$i++], //Race
                'column_m' => $row[$i++], //English Language Learner
                'column_n' => $row[$i++], //Special Education
                'column_o' => $row[$i++], //Economically Disadvantaged
                'column_p' => $row[$i++], //Migrant
                'column_q' => $row[$i++], //Class(es)
                'column_r' => $row[$i++], //Class Teacher(s)
                'column_s' => $row[$i++], //Report Group(s)
                'column_t' => $row[$i++], //First Lesson Completion Date
                'column_u' => $row[$i++], //Most Recent Lesson Completion Date
                'column_v' => $row[$i++], //Year-to-Date Overall Time on Task (min)
                'column_w' => $row[$i++], //Year-to-Date Overall Lessons Passed
                'column_x' => $row[$i++], //Year-to-Date Overall Lessons Completed
                'column_y' => $row[$i++], //Year-to-Date Overall % Lessons Passed
                'column_z' => $row[$i++], //Year-to-Date Number and Operations Time on Task (min)
                'column_aa' => $row[$i++], //Year-to-Date Number and Operations Lessons Passed
                'column_ab' => $row[$i++], //Year-to-Date Number and Operations Lessons Completed
                'column_ac' => $row[$i++], //Year-to-Date Number and Operations % Lessons Passed
                'column_ad' => $row[$i++], //Year-to-Date Algebra and Algebraic Thinking Time on Task (min)
                'column_ae' => $row[$i++], //Year-to-Date Algebra and Algebraic Thinking Lessons Passed
                'column_af' => $row[$i++], //Year-to-Date Algebra and Algebraic Thinking Lessons Completed
                'column_ag' => $row[$i++], //Year-to-Date Algebra and Algebraic Thinking % Lessons Passed
                'column_ah' => $row[$i++], //Year-to-Date Measurement and Data Time on Task (min)
                'column_ai' => $row[$i++], //Year-to-Date Measurement and Data Lessons Passed
                'column_aj' => $row[$i++], //Year-to-Date Measurement and Data Lessons Completed
                'column_ak' => $row[$i++], //Year-to-Date Measurement and Data % Lessons Passed
                'column_al' => $row[$i++], //Year-to-Date Geometry Time on Task (min)
                'column_am' => $row[$i++], //Year-to-Date Geometry Lessons Passed
                'column_an' => $row[$i++], //Year-to-Date Geometry Lessons Completed
                'column_ao' => $row[$i++], //Year-to-Date Geometry % Lessons Passed

            ];
            IReadyMathMinutes::create($data);
            $inserts++;
        }
        $table = EasyCBMFall::getTableName();
        $this->reprocessTeacherStudentForATable($table,$cycle);
        return $inserts;
    }

    protected function loadRecords_on_math_lists($rows,Cycle $cycle) {
        MathList::removeRecordsOnCurrentCycle($cycle);
        $inserts = 0;
        foreach ($rows as $row) {
            if (getenv("APP_ENV") == "PROD" || getenv("IS_TESTING")=="Y") {
                $row[0] = encrypt($row[0]); //HIPPA & ERPA
                $row[1] = encrypt($row[1]); //HIPPA & ERPA
                //$row[2] = encrypt($row[2]); //HIPPA & ERPA
            }
            $i = 0;
            $data = [
                'created_by' => Auth::id(), //created_by
                'student_id' => $row[2], //student_id
                'cycle_id' => $cycle->id, //student_id
                'column_a' => $row[$i++], //Student Last Name
                'column_b' => $row[$i++], //Student First Name
                'column_c' => $row[$i++], //SSID
                'column_d' => $row[$i++], //Grade
                'column_e' => $row[$i++], //SIS
                'column_f' => $row[$i++], //Qualifying Subject
                'column_g' => $row[$i++], //Teacher Name
                'column_h' => $row[$i++], //Diagnostic Placement
                'column_i' => $row[$i++], //Qualified for Intervention
                'column_j' => $row[$i++], //Recommended Program
                'column_k' => $row[$i++], //Student School Email
                'column_l' => $row[$i++], //SPED Y/N
                'column_m' => $row[$i++], //SAI Teacher
                'column_n' => $row[$i++], //Easycbm Fall Assessment Score
                'column_o' => $row[$i++], //Intervention selection
                'column_p' => $row[$i++], //6-8th Grade Only                   PAPER REQUEST
                'column_q' => $row[$i++], //iReady mid year Relative Placement
                'column_r' => $row[$i++], //Growth iReady
                'column_s' => $row[$i++], //Easycbm Spring Assessment Score (add as comment)
                'column_t' => $row[$i++], //iReady Post Test Relative Placement
                'column_u' => $row[$i++], //Growth iReady
                'column_v' => $row[$i++], //Easycbm Fall Assessment Point/Percent
                'column_w' => $row[$i++], //Easycbm Winter Assessment Point/Percent
                'column_x' => $row[$i++], //Easycbm Spring Assessment Point/Percent
                'column_y' => $row[$i++], //Growth Easycbm points/percent
                'column_z' => $row[$i++], //Class info link
                'column_aa' => $row[$i++], //Notes
            ];
            MathList::create($data);
            $inserts++;
        }
        $table = EasyCBMFall::getTableName();
        $this->reprocessTeacherStudentForATable($table,$cycle);
        return $inserts;
    }

    protected function loadRecords_on_attendance_elas($rows,Cycle $cycle) {
        AttendanceEla::removeRecordsOnCurrentCycle($cycle);
        $inserts = 0;
        foreach ($rows as $row) {
            if (getenv("APP_ENV") == "PROD" || getenv("IS_TESTING")=="Y") {
                //$row[0] = encrypt($row[0]); //HIPPA & ERPA
                $row[1] = encrypt($row[1]); //HIPPA & ERPA
                $row[2] = encrypt($row[2]); //HIPPA & ERPA
            }
            $i = 0;
            $data = [
                'created_by' => Auth::id(), //created_by
                'student_id' => $row[0], //student_id
                'cycle_id' => $cycle->id, //student_id
                'column_a' => $row[$i++], //SSID
                'column_b' => $row[$i++], //Student Last Name
                'column_c' => $row[$i++], //Student First Name
                'column_d' => $row[$i++], //44993
                'column_e' => $row[$i++], //44994
                'column_f' => $row[$i++], //44995
                'column_g' => $row[$i++], //44996
                'column_h' => $row[$i++], //Percentage of attendance
            ];
            AttendanceEla::create($data);
            $inserts++;
        }
        $table = EasyCBMFall::getTableName();
        $this->reprocessTeacherStudentForATable($table,$cycle);
        return $inserts;
    }

    protected function loadRecords_on_attendance_maths($rows,Cycle $cycle) {
        AttendanceMath::removeRecordsOnCurrentCycle($cycle);
        $inserts = 0;
        foreach ($rows as $row) {
            if (getenv("APP_ENV") == "PROD" || getenv("IS_TESTING")=="Y") {
                //$row[0] = encrypt($row[0]); //HIPPA & ERPA
                $row[1] = encrypt($row[1]); //HIPPA & ERPA
                $row[2] = encrypt($row[2]); //HIPPA & ERPA
            }
            $i = 0;
            $data = [
                'created_by' => Auth::id(), //created_by
                'student_id' => $row[0], //student_id
                'cycle_id' => $cycle->id, //student_id
                'column_a' => $row[$i++], //SSID
                'column_b' => $row[$i++], //Student Last Name
                'column_c' => $row[$i++], //Student First Name
                'column_d' => $row[$i++], //44993
                'column_e' => $row[$i++], //44994
                'column_f' => $row[$i++], //44995
                'column_g' => $row[$i++], //44996
                'column_h' => $row[$i++], //Percentage of attendance
            ];
            AttendanceMath::create($data);
            $inserts++;
        }
        $table = EasyCBMFall::getTableName();
        $this->reprocessTeacherStudentForATable($table,$cycle);
        return $inserts;
    }


    protected function loadRecords_on_teacher_students($rows,Cycle $cycle) {
        TeacherStudent::removeRecordsOnCurrentCycle($cycle);
        TeacherStudent::clearTeacherIdFromAllTables();
        $inserts = 0;
        foreach ($rows as $row) {
            $name = "";
            if (getenv("APP_ENV") == "PROD" || getenv("IS_TESTING")=="Y") {
                $row[5] = encrypt($row[5]); //HIPPA & ERPA
                $row[6] = encrypt($row[6]); //HIPPA & ERPA
                $name = encrypt($row[1] . ' ' . $row[0]); //HIPPA & ERPA
                $row[0] = encrypt($row[0]); //HIPPA & ERPA
                $row[1] = encrypt($row[1]); //HIPPA & ERPA
            }
            $i = 0;
            // All the other tables will be updates via
            // TeacheStudentObserver
            $data = [
                'cycle_id' => $cycle->id, //cicly id
                'created_by' => Auth::id(), //created_by
                'teacher_id' => $row[3],
                'email' => $row[2],
                'name' => $name,
                'student_list' => "",
                'student_id' => $row[8],
                'first_name' => $row[0],
                'last_name' => $row[1],
                'column_d' => $row[3],
                'column_e' => $row[4],
                'column_f' => $row[5],
                'column_g' => $row[6],
                'column_h' => $row[7],
                'column_i' => $row[8],
                'column_j' => $row[9],
            ];
            TeacherStudent::create($data);
            $inserts++;
        }
        $table = EasyCBMFall::getTableName();
        $this->reprocessTeacherStudentForATable($table,$cycle);
        return $inserts;
    }

    protected function removeFileAndUpdateProcess(FileUploads $fileToUploadInfo,$fileName) {
        $fileToUploadInfo->status = 1;
        $fileToUploadInfo->processed_on = Carbon::now()->toDateTimeString();
        $fileToUploadInfo->save();
        unlink($fileName);
        $path = storage_path('app/');
        $filePath = $path . $fileToUploadInfo->file_path ;
        if (\File::exists($filePath)) \File::deleteDirectory($filePath);

    }

    protected function consolidateFiles() {
        set_time_limit(0);
        ini_set('memory_limit','-1');
        $cycle = Cycle::getCurrentCycle();
        // step 1 find student Id for all students on missing files
        //FreckleMinutes::updateStudentIDFromStudentList($cycle);
        // $inserted = 943;
        // TeacherStudent::reprocessTeacherStudentForAllTables();
        // return $inserted;

        Consolidated::removeRecordsOnCurrentCycle($cycle); // remove all the records for that cycle

        $students = StudentList::getAllRecordsOnCycle($cycle);
        $inserted = 0;
        if (!$students) {
            return false;
        }
        foreach ($students as $student) {
            $allTables = $this->getAllRowsFromAllTabsByStudent($cycle,$student);
            $this->createConsolidatedRecord($student,$cycle,$allTables);

            $inserted++;
            //dd($data);
        }
        // step 2 find student Id for all math-lists

        $students = MathList::getAllRecordsOnCycle($cycle);
        if (!$students) {
            return false;
        }
        foreach ($students as $student) {
            if (!Consolidated::checkIfStudentAlreadyExistsOnCycle($cycle,$student)) {
                $allTables = $this->getAllRowsFromAllTabsByStudent($cycle,$student);
                $this->createConsolidatedRecord($student,$cycle,$allTables);
                $inserted++;
            }

            //dd($data);
        }
        TeacherStudent::reprocessTeacherStudentForAllTables();
        return $inserted;
    }

    protected function createConsolidatedRecord($student,$cycle,$allTables) {
        extract($allTables);
        $data = [
            'created_by' => Auth::id(), //created_by
            'student_id' => $student->student_id, //student id
            'cycle_id' => $cycle->id,
            'column_a' => $student->student_id, //Student ID
            'column_b' => JMHelper::JMEncrypt($student->column_a), //Student Last Name
            'column_c' => JMHelper::JMEncrypt($student->column_b), //Student First Name
            'column_d' => $student->column_d, //Grade
            'column_e' => $student->column_e, //SIS
            'column_f' => $student->column_f, //Qualifying Subject 1
            'column_g' => $student->column_g, //Teacher Name
            'column_h' => JMHelper::JMGetValues($math_lists,'column_f'), //Qualifying Subject 2
            'column_i' => $student->column_j, //INTERVENTION PROGRAM RECOMMENDED
            'column_j' => JMHelper::JMGetValues($math_lists,'column_j'), //INTERVENTION PROGRAM RECOMMENDED
            'column_k' => $student->column_o, //INTERVENTION PROGRAM SELECTED
            'column_l' => JMHelper::JMGetValues($math_lists,'column_o'), //IREADY RELATIVE PLACEMENT MATH FALL
            //
            'column_m' => JMHelper::JMGetValues($i_ready_math_boys,'column_ab'), //IREADY LEVEL MATH FALL
            'column_n' => JMHelper::JMGetValues($i_ready_math_boys,'column_ae'), //IREADY POINTS READING FALL
            'column_o' => JMHelper::JMGetValues($i_ready_math_boys,'column_ac'), //IREADY POINTS READING FALL
            //
            'column_p' => JMHelper::JMGetValues($i_ready_reading_boy_s,'column_ab'), //IREADY POINTS READING FALL
            'column_q' => JMHelper::JMGetValues($i_ready_reading_boy_s,'column_ae'), //IREADY POINTS READING FALL
            'column_r' => JMHelper::JMGetValues($i_ready_reading_boy_s,'column_ac'), //IREADY POINTS READING FALL
            //
            'column_s' => JMHelper::JMGetValues($i_ready_math_mid_years,'column_ab'), //IREADY POINTS MATH MID YEAR
            'column_t' => JMHelper::JMGetValues($i_ready_math_mid_years,'column_ae'), //IREADY RELATIVE PLACEMENT MATH MID YEAR
            'column_u' => JMHelper::JMGetValues($i_ready_math_mid_years,'column_ac'), //IREADY LEVEL MATH MID YEAR
            //
            'column_v' => JMHelper::JMGetValues($i_ready_reading_mid_years,'column_ab'), //IREADY POINTS READING MID YEAR
            'column_w' => JMHelper::JMGetValues($i_ready_reading_mid_years,'column_ae'), //IREADY RELATIVE PLACEMENT READING MID YEAR
            'column_x' => JMHelper::JMGetValues($i_ready_reading_mid_years,'column_ac'), //IREADY LEVEL READING MID YEAR
            //
            'column_y'  => JMHelper::JMGetValues($i_ready_math_eoy_s,'column_ab'), //IREADY POINTS MATH END OF YEAR
            'column_z'  => JMHelper::JMGetValues($i_ready_math_eoy_s,'column_ae'), //IREADY RELATIVE PLACEMENT MATH END OF YEAR
            'column_aa' => JMHelper::JMGetValues($i_ready_math_eoy_s,'column_ac'), //IREADY LEVEL MATH END OF YEAR
            //
            'column_ab' => JMHelper::JMGetValues($i_ready_reading_eoy_s,'column_ab'), //IREADY POINTS READING END OF YEAR
            'column_ac' => JMHelper::JMGetValues($i_ready_reading_eoy_s,'column_ae'), //IREADY RELATIVE PLACEMENT READING END OF YAER
            'column_ad' => JMHelper::JMGetValues($i_ready_reading_eoy_s,'column_ac'), //IREADY LEVEL READING END OF YEAR
            //
            'column_ae' => '', //IREADY GROWTH POINTS MATH MID YEAR
            'column_af' => '', //IREADY LEVELS MATH GROWTH MID YEAR
            'column_ag' => '', //IREADY GROWTH POINTS READING MID YEAR
            'column_ah' => '', //IREADY LEVELS READING GROWTH MID YEAR
            'column_ai' => '', //IREADY GROWTH POINTS MATH END OF YEAR
            'column_aj' => '', //IREADY LEVELS MATH GROWTH END OF YEAR
            'column_ak' => '', //IREADY GROWTH POINTS READING END OF YEAR
            'column_al' => '', //IREADY LEVELS READING GROWTH END OF YEAR
            //
            'column_am' => JMHelper::JMGetValues($easy_cbm_falls,'column_ad'), //FLUENCY Percentile
            'column_an' => JMHelper::JMGetValues($easy_cbm_falls,'column_aj'), //VOCAB Percentile
            'column_ao' => JMHelper::JMGetValues($easy_cbm_falls,'column_z'), //PROF Passage Reading
            'column_ap' => JMHelper::JMGetValues($easy_cbm_falls,'column_t'), //letter name accuracy
            'column_aq' => JMHelper::JMGetValues($easy_cbm_falls,'column_w'), //letter sound accuracy
            'column_ar' => JMHelper::JMGetValues($easy_cbm_falls,'column_am'), //word accuracy
            'column_as' => JMHelper::JMGetValues($easy_cbm_falls,'column_ag'), //phoneme accuracy
            'column_at' => JMHelper::JMGetValues($easy_cbm_falls,'column_as'), //READING RISK
            'column_au' => JMHelper::JMGetValues($easy_cbm_falls,'column_ap'), //PROF MATH PERCENTILE
            'column_av' => JMHelper::JMGetValues($easy_cbm_falls,'column_at'), //MATH RISK
            //
            'column_aw' => JMHelper::JMGetValues($easy_cbm_progmons,'column_s'), //Progress Monitoring Test Given
            'column_ax' => JMHelper::JMGetValues($easy_cbm_progmons,'column_w'), //Progress Monitoring Accuracy Percentile
            'column_ay' => JMHelper::JMGetValues($star_fall_maths,'column_j'), //STAR Assessment Math Fall
            'column_az' => JMHelper::JMGetValues($star_fall_readings,'column_j'), //STAR Assessment Reading Fall
            'column_ba' => JMHelper::JMGetValues($star_mid_year_maths,'column_q'), //STAR Assessment Math Mid Year
            'column_bb' => JMHelper::JMGetValues($star_mid_year_readings,'column_t'), //STAR Assessment Reading Mid Year
            'column_bc' => JMHelper::JMGetValues($star_eoy_maths,'column_q'), //STAR Assessment Math End of Year
            'column_bd' => JMHelper::JMGetValues($star_eoy_readings,'column_t'), //STAR Assessment Reading End of Year
            //
            'column_be' => '', //STAR Assessment GROWTH Math Mid Year
            'column_bf' => '', //STAR Assessment GROWTH Reading Mid Year
            'column_bg' => '', //STAR Assessment GROWTH Math End of Year
            'column_bh' => '', //STAR Assessment GROWTH Reading End of Year
            //
            'column_bi' => '',
            //
            'column_bj' => JMHelper::JMGetValues($i_ready_math_minutes,'column_v'),
            'column_bk' => JMHelper::JMGetValues($i_ready_reading_minutes,'column_v'),
            'column_bl' => JMHelper::JMGetValues($freckle_minutes,'column_i'),
            'column_bm' => JMHelper::JMGetValues($freckle_minutes,'column_j'),
            'column_bn' => JMHelper::JMGetValues($read180_minutes,'column_h'),
            'column_bn' => JMHelper::JMGetValues($v_math_minutes,'column_h'),
            'column_bp' => JMHelper::JMGetValues($math180_minutes,'column_h'),
            //
            'column_bq' => $student->column_z,
            'column_br' => $student->column_w, //Notes

        ];

        $data['column_ae'] = JMHelper::JMCalculate($data,'column_s','column_m','-');
        $data['column_af'] = JMHelper::JMCalculate($data,'column_u','column_o','-');
        $data['column_ag'] = JMHelper::JMCalculate($data,'column_v','column_p','-');
        $data['column_ah'] = JMHelper::JMCalculate($data,'column_x','column_r','-');
        $data['column_ai'] = JMHelper::JMCalculate($data,'column_y','column_m','-');
        $data['column_aj'] = JMHelper::JMCalculate($data,'column_aa','column_o','-');
        $data['column_ak'] = JMHelper::JMCalculate($data,'column_ab','column_p','-');
        $data['column_al'] = JMHelper::JMCalculate($data,'column_ad','column_r','-');
        //
        $data['column_be'] = JMHelper::JMCalculate($data,'column_ba','column_ay','-');
        $data['column_bf'] = JMHelper::JMCalculate($data,'column_bb','column_az','-');
        $data['column_bg'] = JMHelper::JMCalculate($data,'column_bc','column_ay','-');
        $data['column_bh'] = JMHelper::JMCalculate($data,'column_bd','column_az','-');

        Consolidated::create($data);
    }



    protected function getAllRowsFromAllTabsByStudent(Cycle $cycle, $student) {


        //$attendances = Attendance::getAllRecordsByStudentIDOnCycle($cycle,$student->student_id);
        $student_list = StudentList::getAllRecordsByStudentIDOnCycle($cycle,$student->student_id);
        $attendance_elas = AttendanceEla::getAllRecordsByStudentIDOnCycle($cycle,$student->student_id);
        $attendance_maths = AttendanceMath::getAllRecordsByStudentIDOnCycle($cycle,$student->student_id);
        $easy_cbm_falls = EasyCBMFall::getAllRecordsByStudentIDOnCycle($cycle,$student->student_id);
        $easy_cbm_progmons = EasyCBMProgMon::getAllRecordsByStudentIDOnCycle($cycle,$student->student_id);
        $freckle_minutes = FreckleMinutes::getAllRecordsByStudentIDOnCycle($cycle,$student->student_id);
        $math_lists = MathList::getAllRecordsByStudentIDOnCycle($cycle,$student->student_id);
        $i_ready_math_boys = IReadyMathBOY::getAllRecordsByStudentIDOnCycle($cycle,$student->student_id);
        $i_ready_math_eoy_s = IReadyMathEOY::getAllRecordsByStudentIDOnCycle($cycle,$student->student_id);
        $i_ready_math_mid_years = IReadyMathMidYear::getAllRecordsByStudentIDOnCycle($cycle,$student->student_id);
        $i_ready_reading_boy_s = IReadyReadingBOY::getAllRecordsByStudentIDOnCycle($cycle,$student->student_id);
        $i_ready_reading_eoy_s = IReadyReadingEOY::getAllRecordsByStudentIDOnCycle($cycle,$student->student_id);
        $i_ready_reading_mid_years = IReadyReadingMidYear::getAllRecordsByStudentIDOnCycle($cycle,$student->student_id);
        $math180_minutes = Math180Minutes::getAllRecordsByStudentIDOnCycle($cycle,$student->student_id);
        $read180_minutes = Read180Minutes::getAllRecordsByStudentIDOnCycle($cycle,$student->student_id);
        //$sheet15s = Sheet15::getAllRecordsByStudentIDOnCycle($cycle,$student->student_id);
        $star_eoy_maths = StarEOYMath::getAllRecordsByStudentIDOnCycle($cycle,$student->student_id);
        $star_eoy_readings = StarEOYReading::getAllRecordsByStudentIDOnCycle($cycle,$student->student_id);
        $star_fall_maths = StarFallMath::getAllRecordsByStudentIDOnCycle($cycle,$student->student_id);
        $star_fall_readings = StarFallReading::getAllRecordsByStudentIDOnCycle($cycle,$student->student_id);
        $star_mid_year_maths = StarMidYearMath::getAllRecordsByStudentIDOnCycle($cycle,$student->student_id);
        $star_mid_year_readings = StarMidYearReading::getAllRecordsByStudentIDOnCycle($cycle,$student->student_id);
        $trans_math_minutes = TransMathMinutes::getAllRecordsByStudentIDOnCycle($cycle,$student->student_id);
        $i_ready_math_minutes = IReadyMathMinutes::getAllRecordsByStudentIDOnCycle($cycle,$student->student_id);
        $i_ready_reading_minutes = IReadyReadingMinutes::getAllRecordsByStudentIDOnCycle($cycle,$student->student_id);
        $v_math_minutes = VMathMinutes::getAllRecordsByStudentIDOnCycle($cycle,$student->student_id);
        $return = compact(
            'student',
            'student_list',
            //'attendances',
            'easy_cbm_falls',
            'easy_cbm_progmons',
            'freckle_minutes',
            'math_lists',
            'attendance_elas',
            'attendance_maths',
            'i_ready_math_boys',
            'i_ready_math_eoy_s',
            'i_ready_math_mid_years',
            'i_ready_reading_boy_s',
            'i_ready_reading_eoy_s',
            'i_ready_reading_mid_years',
            'math180_minutes',
            'read180_minutes',
            'star_eoy_maths',
            'star_eoy_readings',
            'star_fall_maths',
            'star_fall_readings',
            'star_mid_year_maths',
            'star_mid_year_readings',
            'trans_math_minutes',
            'i_ready_math_minutes',
            'i_ready_reading_minutes',
            'v_math_minutes',
        );
        return $return;
    }

    protected function generateReport($id) {
        $consolidate = Consolidated::find($id);

        $cycle = Cycle::getCurrentCycle();

        if (!$cycle || !$consolidate ) {
            return false;
        }
        $student = StudentList::getAllRecordsByStudentIDOnCycle($cycle,$consolidate->student_id);
        $isValid = 0;
        if (!$student ) {
            $student = MathList::getAllRecordsByStudentIDOnCycle($cycle,$consolidate->student_id);
            if (!$student ) {
                $isValid = 0;
            } else {
                $isValid = 1;
            }
        } else {
            $isValid = 1;
        }
        if ($isValid == 0 ) {
            return false;
        }
        $student = $student[0];
        $student_list = $student[0];

        $allTables = FileUploads::getAllRowsFromAllTabsByStudent($cycle,$student,$consolidate);

        return [$allTables,$consolidate];

    }

    protected function purgeUploadedFiles() {
        // this purge happend all Sundays
        if(date('D') == 'Sun') {
            $data = [
                'status' => 2  // inactived, uploaded but never used
            ];
            $this->where('status',0)
                ->update($data);
        }
    }

    protected function reprocessTeacherStudentForATable($table,$cycle) {
        $teachersStudents = [];
        //$teachersStudents = TeacherStudent::select('student_id')->get()->keyBy('teacher_id')->toArray();
        $rows = TeacherStudent::orderBy('teacher_id')
                    ->orderBy('student_id')
                    ->get(['student_id','teacher_id']);
        foreach ($rows as $row) {
            $teachersStudents[$row->teacher_id][] = $row->student_id;
        }
        Log::info($table);
        DB::disableQueryLog();
        foreach ($teachersStudents as $teacherId => $teachersStudent) {
            foreach ($teachersStudent as $studentID) {
                //echo ($teacherId . " -> " . $studentID) . "<br>";
                $myTable = $table;
                DB::table($myTable)->select(['id'])
                    ->where('cycle_id',$cycle->id)
                    ->where('student_id',$studentID)
                    ->whereNull('teacher_id')
                    ->chunkById(100, function ($rows) use($teacherId,$myTable) {
                        //dd($rows);
                        foreach($rows as $row) {
                            DB::table($myTable)
                                ->where('id',$row->id)
                                ->update([
                                    'teacher_id' => $teacherId
                                ]);
                        }
                        unset($rows);
                    });

                //$myModel::UpdateTeacherIdToItsStudents($teacherId,$studentID,$cycle);
            }
        }
        Log::info("Completed -> " . $table);
        Log::info('MEMORY USAGE: '.memory_get_usage(true) );
    }
}
