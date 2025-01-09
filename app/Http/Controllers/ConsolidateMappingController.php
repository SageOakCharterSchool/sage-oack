<?php

namespace App\Http\Controllers;

use App\Exports\ConsolidateExport;
use App\Models\ConsolidateMapping;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\ConsolidateMappingRequest;
use App\Jobs\GenerateConsolidatedRecords;
use App\Models\ConsolidateGeneration;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\View;
use App\Models\Cycle;
use App\Models\Formula;
use App\Models\Section;
use App\Models\TablesMapping;
use LaracraftTech\LaravelDynamicModel\DynamicModel;
use LaracraftTech\LaravelDynamicModel\DynamicModelFactory;
use Illuminate\Support\Facades\Schema;
use League\CommonMark\Extension\Table\TableSection;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\RichText\RichText;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;



class ConsolidateMappingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if (!\Auth::user()->isAdmin()) {
            session()->flash('error-message', 'Wrong options');
            return redirect("/home");
        }
        $cycle = Cycle::getCurrentCycle();
        $consolidateMappings = ConsolidateMapping::where('cycle_id', $cycle->id)
            ->orderBy('screen_sort')
            ->paginate();
        $consolidateGeneration = ConsolidateGeneration::checkstatus();
        return view('consolidate-mapping.index', compact('consolidateMappings', 'consolidateGeneration'))
            ->with('i', ($request->input('page', 1) - 1) * $consolidateMappings->perPage());
    }

    public function consolidatedGeneration()
    {

        $consolidateGeneration = ConsolidateGeneration::checkstatus();
        if ($consolidateGeneration->status <= 1) {
            ConsolidateGeneration::markGenerationAsInProcess(2);
            if (getenv("DISPATCH_JOBS") == 0) {
                $job = new GenerateConsolidatedRecords();
                $job->handle();
            } else {
                GenerateConsolidatedRecords::dispatch();
            }
            return Redirect::route('consolidate-mappings.index')
                ->with('success', 'Consolidated Generation submitted to queue and will be processes in a moment.');
        } else {
            return Redirect::route('consolidate-mappings.index')
                ->with('error', 'Consolidated Generation is in process, you can not submitted until is completed');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $cycle = Cycle::getCurrentCycle();
        $consolidateMapping = new ConsolidateMapping();
        $sql = "SELECT concat(master_tables.id,'->',tables_mappings.column) as map_id , concat(master_tables.table_alias, '-> ',tables_mappings.column, ' -> ' , tables_mappings.column_title) as field_name FROM tables_mappings join master_tables ON master_tables.id = tables_mappings.table_id
            where master_tables.cycle_id = ?
            ORDER BY master_tables.table_name, tables_mappings.id ";
        $fieldsToSelect = \DB::select($sql, [$cycle->id]);
        $formulasToUse = Formula::getFormulasToSelect($cycle->id);
        $sectionsToUse = Section::getSectionsToSelect();
        //dd($fieldsToSelect);
        return view('consolidate-mapping.create', compact('consolidateMapping', 'fieldsToSelect', 'cycle', 'formulasToUse','sectionsToUse'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ConsolidateMappingRequest $request): RedirectResponse
    {
        $data = $request->validated();
        if ($request->field_source != "") {
            $fieldInfo = explode("->", $request->field_source);
            if ($fieldInfo) {
                $data['table_source'] = $fieldInfo[0];
                $data['formula_id'] = null;
            }
        }
        if ($request->formula_id != "") {
            $data['table_source'] = null;
            $data['field_source'] = null;
        }
        $data["created_at"] =  \Carbon\Carbon::now(); # new \Datetime()
        $data["updated_at"] = \Carbon\Carbon::now(); # new \Datetime()
        $data["section_id"] = $request->section_id;
        ConsolidateMapping::create($data);

        return Redirect::route('consolidate-mappings.index')
            ->with('success', 'ConsolidateMapping created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $cycle = Cycle::getCurrentCycle();
        $consolidateMapping = ConsolidateMapping::where('id', $id)
            ->where('cycle_id', $cycle->id)
            ->first();

        return view('consolidate-mapping.show', compact('consolidateMapping'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $cycle = Cycle::getCurrentCycle();
        $consolidateMapping = ConsolidateMapping::where('id', $id)
            ->where('cycle_id', $cycle->id)
            ->first();
        $sql = "SELECT  concat(master_tables.id,'->',tables_mappings.column) as map_id , tables_mappings.id, concat(master_tables.table_alias, '-> ',tables_mappings.column, ' -> ' , tables_mappings.column_title) as field_name FROM tables_mappings join master_tables ON master_tables.id = tables_mappings.table_id
            where master_tables.cycle_id = ?
            ORDER BY master_tables.table_name, tables_mappings.id ";
        $fieldsToSelect = \DB::select($sql, [$cycle->id]);
        $formulasToUse = Formula::getFormulasToSelect($cycle->id);
        $sectionsToUse = Section::getSectionsToSelect();
        //dd($fieldsToSelect);
        //dd($formulasToUse);

        return view('consolidate-mapping.edit', compact('consolidateMapping', 'fieldsToSelect', 'cycle', 'formulasToUse','sectionsToUse'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ConsolidateMappingRequest $request, ConsolidateMapping $consolidateMapping): RedirectResponse
    {
        $data = $request->validated();
        //dd($request->all());
        if ($request->field_source != "") {
            $fieldInfo = explode("->", $request->field_source);
            if ($fieldInfo) {
                $data['table_source'] = $fieldInfo[0];
                $data['formula_id'] = null;
            }
        }
        if ($request->formula_id != "") {
            $data['table_source'] = null;
            $data['field_source'] = null;
        }

        $data["section_id"] = $request->section_id;
        $consolidateMapping->update($data);

        return Redirect::route('consolidate-mappings.index')
            ->with('success', 'ConsolidateMapping updated successfully');
    }

    public function destroy($id): RedirectResponse
    {
        ConsolidateMapping::find($id)->delete();

        return Redirect::route('consolidate-mappings.index')
            ->with('success', 'ConsolidateMapping deleted successfully');
    }



    public function consolidatedViewCSV(Request $request, $cycleId=null, $sectionId=null, $overrideCycle = null)
    {

        $this->consolidatedView($request, $sectionId,$overrideCycle = null, 'CSV');
    }
    public function consolidatedViewExcel(Request $request, $cycleId=null, $sectionId=null, $overrideCycle = null)
    {
        $this->consolidatedView($request, $sectionId,$overrideCycle = null, 'EXCEL');
    }
    public function consolidatedView(Request $request, $sectionId=null, $overrideCycle = null, $exportFormat = null)
    {
        //dd($request, $sectionId, $overrideCycle, $exportFormat);
        $return = ConsolidateMapping::generateReport($request, $sectionId, $overrideCycle, $exportFormat);
        $rows = $return['rows'];
        $consolidatedBasicFields = $return['consolidatedBasicFields'];
        $consolidatedFields = $return['consolidatedFields'];
        $cycles = $return['cycles'];
        $sections = $return['sections'];

        if ($rows->isEmpty()) {
            session()->flash('error-message', 'No Data for that cycle ');
        }
        if (!$exportFormat) {
            //dd($sections);
            return view('consolidate-mapping.view-consolidated', compact('consolidatedFields', 'consolidatedBasicFields','rows', 'cycles','overrideCycle','sections','sectionId','exportFormat'));
        } elseif ($exportFormat == "CSV") {
            //dd($exportFormat);
            $fielMapping = [];
            $csvRows = [];
            $i = 1;
            foreach ($consolidatedBasicFields as $consolidatedField) {
                $fielMapping[$consolidatedField[1]] = $consolidatedField[0];
                $csvRows[$i][] = $consolidatedField[1];
            }
            foreach ($consolidatedFields as $k => $consolidatedField) {
                if (!isset($consolidatedBasicFields[$k])) {
                    if (!$sectionId || $sectionId == 0) {
                        $fielMapping[$consolidatedField[1]] = $consolidatedField[0];
                        $csvRows[$i][] = $consolidatedField[1];
                    } else {
                        if (isset($sections[$consolidatedField[2]])) {
                            if ($sectionId == $consolidatedField[2]) {
                                $fielMapping[$consolidatedField[1]] = $consolidatedField[0];
                                $csvRows[$i][] = $consolidatedField[1];
                            }
                        }
                    }

                }
            }
            $i++;
            foreach ($rows as $row) {
                foreach ($consolidatedBasicFields as $consolidatedField) {
                    $tmp = str_replace("\r","",$row[$consolidatedField[0]]);
                    $tmp = str_replace("\n","",$tmp);
                    $csvRows[$i][] = $tmp;
                }
                //dd($consolidatedFields,$consolidatedBasicFields);
                //dd($sectionId);
                foreach ($consolidatedFields as $k => $consolidatedField) {
                    if (!isset($consolidatedBasicFields[$k])) {
                        if (!$sectionId || $sectionId == 0) {
                            //dd($k,$consolidatedField);
                            $tmp = str_replace("\r","",$row[$consolidatedField[0]]);
                            $tmp = str_replace("\n","",$tmp);
                            $csvRows[$i][] = $tmp;
                        } else {
                            if (isset($sections[$consolidatedField[2]])) {
                                if ($sectionId == $consolidatedField[2]) {
                                    $tmp = str_replace("\r","",$row[$consolidatedField[0]]);
                                    $tmp = str_replace("\n","",$tmp);
                                    $csvRows[$i][] = $tmp;
                                }
                            }
                        }
                    }
                }
                $i++;
            }

            // Set PHP headers for CSV output.
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename=consolidated_report_' . date("Y_m_d") . '.csv');
            $output = fopen('php://output', 'w');
            // Write headers to CSV file.
            //dd($csvRows);
            foreach ($csvRows as $data_item) {
                //dd($data_item);
                fputcsv($output, $data_item);
            }
            fclose($output);
        } elseif ($exportFormat == "EXCEL") {

            $spreadsheet = new Spreadsheet();

            // Set document properties
            $spreadsheet->getProperties()->setCreator('SageOak SIP')
                ->setTitle('SIP Report Consolidated');

            $i = "A";
            $excelRow= 1;
            foreach ($sections as $section) {
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue($i.$excelRow, $section->section);
                $spreadsheet->getActiveSheet()->getStyle($i.$excelRow)->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setARGB(str_replace("#",'',$section->color));
                $i++;
            }

            $excelRow = 3;
            $i = "A";
            foreach ($consolidatedBasicFields as $consolidatedField) {
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue($i.$excelRow, $consolidatedField[1]);
                $i++;
            }
            foreach ($consolidatedFields as $k => $consolidatedField) {
                if (!isset($consolidatedBasicFields[$k])) {
                    if (!$sectionId || $sectionId == 0) {
                        $spreadsheet->setActiveSheetIndex(0)
                            ->setCellValue($i.$excelRow, $consolidatedField[1]);
                        if (isset($sections[$consolidatedField[2]])) {
                            $spreadsheet->getActiveSheet()->getStyle($i.$excelRow)->getFill()
                                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                                    ->getStartColor()->setARGB(str_replace("#",'',$sections[$consolidatedField[2]]->color));
                        }
                        $i++;
                    } else {
                        if (isset($sections[$consolidatedField[2]])) {
                            if ($sectionId == $consolidatedField[2]) {
                                $spreadsheet->setActiveSheetIndex(0)
                                    ->setCellValue($i.$excelRow, $consolidatedField[1]);
                                $spreadsheet->getActiveSheet()->getStyle($i.$excelRow)->getFill()
                                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                                    ->getStartColor()->setARGB(str_replace("#",'',$sections[$consolidatedField[2]]->color));
                                $i++;
                            }
                        }
                    }
                }
            }


            foreach ($rows as $row) {
                $i = "A";
                $excelRow++;
                foreach ($consolidatedBasicFields as $consolidatedField) {
                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue($i.$excelRow, $row[$consolidatedField[0]]);
                    $i++;
                }
                //dd($consolidatedFields,$consolidatedBasicFields);
                //dd($sectionId);
                foreach ($consolidatedFields as $k => $consolidatedField) {
                    if (!isset($consolidatedBasicFields[$k])) {
                        if (!$sectionId || $sectionId == 0) {
                            //dd($k,$consolidatedField);
                            $spreadsheet->setActiveSheetIndex(0)
                                ->setCellValue($i.$excelRow, $row[$consolidatedField[0]]);
                            $i++;
                        } else {
                            if (isset($sections[$consolidatedField[2]])) {
                                if ($sectionId == $consolidatedField[2]) {
                                    $spreadsheet->setActiveSheetIndex(0)
                                        ->setCellValue($i.$excelRow, $row[$consolidatedField[0]]);
                                    $i++;
                                }
                            }
                        }
                    }
                }
            }

            // Rename worksheet
            $spreadsheet->getActiveSheet()->setTitle('Main Report');

            // Set active sheet index to the first sheet, so Excel opens this as the first sheet
            $spreadsheet->setActiveSheetIndex(0);

            // Redirect output to a client’s web browser (Xlsx)
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="consolidated_report_'. date("Y-m-d") . '.xlsx"');
            header('Cache-Control: max-age=0');

            $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
            $writer->save('php://output');


            // $html = View::make('consolidate-mapping._view-consolidated-table', compact('consolidatedFields', 'consolidatedBasicFields','rows', 'cycles','overrideCycle','sections','sectionId','exportFormat'))->render();
            // return Excel::download(function($excel) use ($html) {
            //     $excel->sheet('Sheet 1', function($sheet) use ($html) {
            //         $sheet->fromHTML($html);
            //     });
            // }, 'my_file.xlsx');
        }
    }
}
