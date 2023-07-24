<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Consolidated;
use Illuminate\Http\Request;
use App\Helpers\LogActivity;
use App\Models\Cycle;
use App\Models\FileUploads;
use App\Models\StudentList;
use PDF;

class ReportController extends Controller
{

    public function index() {
        return view('reports.reports-list');
    }


    public function showErrors() {

        return view('reports.no-report-generated');
    }

    public function generateConsolidatedReport() {
        LogActivity::addToLog('Generate Consolidated Report');
        $allTablesPerStudent = [];
        $cycle = Cycle::getCurrentCycle();
        if ($cycle) {
            $rows = Consolidated::where('cycle_id',$cycle->id)
                        ->where('student_id','<>','')
                        ->orderBy('column_b','DESC')->get();

            $url = url()->full() . '?to-pdf=Y';
            $isPDF = 'N';

            $html = "";
            foreach ($rows as $row) {
                $result = FileUploads::generateReport($row->id);
                extract($result[0]);
                $consolidate = $result[1];
                $isConsolidated = "Y";
                $html .= view('reports/_individual-report',compact(
                    'isConsolidated',
                    'isPDF',
                    'url',
                    'student',
                    'consolidate',
                    'attendances',
                    'math_lists',
                    'attendance_elas',
                    'attendance_maths',
                    'easy_cbm_falls',
                    'easy_cbm_progmons',
                    'freckle_minutes',
                    'i_ready_math_boys',
                    'i_ready_math_eoy_s',
                    'i_ready_math_mid_years',
                    'i_ready_reading_boy_s',
                    'i_ready_reading_eoy_s',
                    'i_ready_reading_mid_years',
                    'math180_minutes',
                    'read180_minutes',
                    'sheet15s',
                    'star_eoy_maths',
                    'star_eoy_readings',
                    'star_fall_maths',
                    'star_fall_readings',
                    'star_mid_year_maths',
                    'star_mid_year_readings',
                    'trans_math_minutes',
                    'i_ready_math_minutes',
                    'i_ready_reading_minutes',
                    'v_math_minutes')
                )->render();
            }
            $url = url()->full() . '?to-pdf=Y';
            $isPDF = 'N';
            $isConsolidated = "Y";
            if (request()->has('to-pdf')) {
                $isPDF = 'Y';
            }

            if ($isPDF == 'Y') {
                // view()->share('reports/consolidated-report');
                // $pdf = PDF::loadView('reports/consolidated-report',compact('html'));
                // return $pdf->download('pdf_file_' . time() . '.pdf');
            }
            return view('reports/individual-report',compact('allTablesPerStudent','isConsolidated','url','isPDF','html'));

        }
    }
    public function generateIndividualReport($id) {
        LogActivity::addToLog('Generate Individual Report');
        $allTablesPerStudent = [];
        $cycle = Cycle::getCurrentCycle();

        if ($cycle) {
            $consolidated = Consolidated::where('cycle_id',$cycle->id)
                        ->where('id',$id)
                        ->first();
            if (!$consolidated) {
                return view('reports.reports-list');
            }
            $rows = Consolidated::where('cycle_id',$cycle->id)
                        ->where('student_id',$consolidated->student_id)
                        ->orderBy('column_b','DESC')->get();

            $url = url()->full() . '?to-pdf=Y';
            $isPDF = 'N';

            $html = "";
            //dd($rows);
            foreach ($rows as $row) {
                $result = FileUploads::generateReport($row->id);
                //dd($result);
                extract($result[0]);
                $consolidate = $result[1];
                if ($row->id == 1913) {

                    //dd($result,$consolidate);
                }

                $isConsolidated = "Y";
                $html .= view('reports/_individual-report',compact(
                    'isConsolidated',
                    'isPDF',
                    'url',
                    'student',
                    'consolidate',
                    'attendances',
                    'math_lists',
                    'attendance_elas',
                    'attendance_maths',
                    'easy_cbm_falls',
                    'easy_cbm_progmons',
                    'freckle_minutes',
                    'i_ready_math_boys',
                    'i_ready_math_eoy_s',
                    'i_ready_math_mid_years',
                    'i_ready_reading_boy_s',
                    'i_ready_reading_eoy_s',
                    'i_ready_reading_mid_years',
                    'math180_minutes',
                    'read180_minutes',
                    'sheet15s',
                    'star_eoy_maths',
                    'star_eoy_readings',
                    'star_fall_maths',
                    'star_fall_readings',
                    'star_mid_year_maths',
                    'star_mid_year_readings',
                    'trans_math_minutes',
                    'i_ready_math_minutes',
                    'i_ready_reading_minutes',
                    'v_math_minutes')
                )->render();
                //dd($consolidate);
            }

            $url = url()->full() . '?to-pdf=Y';
            $isPDF = 'N';
            $isConsolidated = "Y";
            if (request()->has('to-pdf')) {
                $isPDF = 'Y';
            }

            if ($isPDF == 'Y') {
                view()->share('reports/consolidated-report');
                $pdf = PDF::loadView('reports/consolidated-report',compact('html'));
                return $pdf->download('pdf_file_' . time() . '.pdf');
            }
            if (\Auth::user()->role_as == 1) {
                return view('reports/admin-individual-report',compact('allTablesPerStudent','isConsolidated','url','isPDF','html'));
            } else {
                return view('reports/user-individual-report',compact('allTablesPerStudent','isConsolidated','url','isPDF','html'));
            }

        }
    }

    // public function generateIndividualReport($id) {

    //     LogActivity::addToLog('Generate Individual Report');
    //     $result = FileUploads::generateReport($id);
    //     if (!$result) {
    //         return view('admin/files/no-cycle');
    //     }
    //     extract($result[0]);
    //     $consolidate = $result[1];
    //     $url = url()->full() . '?to-pdf=Y';
    //     $isPDF = 'N';
    //     $isConsolidated = "N";
    //     if (request()->has('to-pdf')) {
    //         $isPDF = 'Y';
    //         view()->share('reports/_individual-report');
    //         $pdf = PDF::loadView('reports/_individual-report', compact(
    //             'isConsolidated',
    //             'isPDF',
    //             'url',
    //             'student',
    //             'consolidate',
    //             'attendances',
    //             'math_lists',
    //             'attendance_elas',
    //             'attendance_maths',
    //             'easy_cbm_falls',
    //             'easy_cbm_progmons',
    //             'freckle_minutes',
    //             'i_ready_math_boys',
    //             'i_ready_math_eoy_s',
    //             'i_ready_math_mid_years',
    //             'i_ready_reading_boy_s',
    //             'i_ready_reading_eoy_s',
    //             'i_ready_reading_mid_years',
    //             'math180_minutes',
    //             'read180_minutes',
    //             'sheet15s',
    //             'star_eoy_maths',
    //             'star_eoy_readings',
    //             'star_fall_maths',
    //             'star_fall_readings',
    //             'star_mid_year_maths',
    //             'star_mid_year_readings',
    //             'trans_math_minutes',
    //             'i_ready_math_minutes',
    //             'i_ready_reading_minutes',
    //             'v_math_minutes'));
    //         // download PDF file with download method
    //         return $pdf->download('pdf_file_' . time() . '.pdf');
    //     }
    //     $isPDF = 'N';
    //     $isConsolidated = "N";

    //     return view('reports/individual-report',compact(
    //         'isPDF',
    //         'url',
    //         'student',
    //         'consolidate',
    //         'attendances',
    //         'math_lists',
    //         'attendance_elas',
    //         'attendance_maths',
    //         'easy_cbm_falls',
    //         'easy_cbm_progmons',
    //         'freckle_minutes',
    //         'i_ready_math_boys',
    //         'i_ready_math_eoy_s',
    //         'i_ready_math_mid_years',
    //         'i_ready_reading_boy_s',
    //         'i_ready_reading_eoy_s',
    //         'i_ready_reading_mid_years',
    //         'math180_minutes',
    //         'read180_minutes',
    //         'sheet15s',
    //         'star_eoy_maths',
    //         'star_eoy_readings',
    //         'star_fall_maths',
    //         'star_fall_readings',
    //         'star_mid_year_maths',
    //         'star_mid_year_readings',
    //         'trans_math_minutes',
    //         'i_ready_math_minutes',
    //         'i_ready_reading_minutes',
    //         'v_math_minutes',
    //         'isConsolidated')
    //     );

    // }


}
