<?php

namespace App\Http\Controllers\admin;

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
    public function showErrors() {

        return view('reports.no-report-generated');
    }

    public function generateIndividualReport($id) {
        LogActivity::addToLog('Generate Individual Report');
        $consolidate = Consolidated::find($id);
        $cycle = Cycle::getCurrentCycle();
        if (!$cycle || !$consolidate ) {
            return view('admin/files/no-cycle');
        }
        $student = StudentList::getAllRecordsByStudentIDOnCycle($cycle,$consolidate->student_id);
        if (!$student ) {
            return view('admin/files/no-cycle');
        }
        $student = $student[0];
        $allTables = FileUploads::getAllRowsFromAllTabsByStudent($cycle,$student);
        extract($allTables);

        $url = url()->full() . '?to-pdf=Y';
        $isPDF = 'N';

        if (request()->has('to-pdf')) {
            $isPDF = 'Y';
            view()->share('reports/_individual-report');
            $pdf = PDF::loadView('reports/_individual-report', compact(
                'isPDF',
                'url',
                'student',
                'consolidate',
                'attendances',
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
                'v_math_minutes'));
            // download PDF file with download method
            return $pdf->download('pdf_file_' . time() . '.pdf');
        }
        $isPDF = 'N';
        return view('reports/individual-report',compact(
            'isPDF',
            'url',
            'student',
            'consolidate',
            'attendances',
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
        );

    }

    public function createPDF() {
        // retreive all records from db
        $data = Employee::all();
        // share data to view
        view()->share('employee',$data);
        $pdf = PDF::loadView('pdf_view', $data);
        // download PDF file with download method
        return $pdf->download('pdf_file.pdf');
      }
}
