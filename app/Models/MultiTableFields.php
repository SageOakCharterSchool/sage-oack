<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Cycle;
use Illuminate\Support\Facades\Auth;


class MultiTableFields extends Model
{
    use HasFactory;
    protected $table = 'multi_table_fields';
    protected $fillable = [
        'teacher_id',
        'student_id',
        'cycle_id',
        'table_id',
        'field_id',
        'row_number',
        'field_value',
        'created_by',
        'action',
    ];

    protected function removeRecordsForTableThisCycle($cycleId,$tableId) {
        //dd($cycleId,$tableId);
        $result = MultiTableFields::where("cycle_id",$cycleId)
                    ->where("table_id",$tableId)
                    ->delete();
    }

    protected function loadDataIntoFile($request) {
        $cycle = Cycle::getCurrentCycle();
        //dd($cycle);
        if ($cycle) {

            $tableName = (int)$request->header('tablename');
            $tableId = (int)$request->table_id;
            $this->removeRecordsForTableThisCycle($cycle->id,$tableId);
            $fieldsForThisTable = TablesMapping::getFieldsForTable($cycle->id,$tableId);
            //dd($fieldsForThisTable);
            $data = [];
            $file = $request->file('file_to_upload');
            $fileName = $file->getclientOriginalName();
            $tmpFileName = \Auth::id() . DIRECTORY_SEPARATOR . uniqid() . '-' . now()->timestamp;
            if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                $folder = 'uploads' . DIRECTORY_SEPARATOR . 'data-files' . DIRECTORY_SEPARATOR . $tmpFileName;
            }else {
                $folder = 'uploads' . DIRECTORY_SEPARATOR . 'data-files' . DIRECTORY_SEPARATOR . $tmpFileName;
            }
            $file->storeAs( $folder , $fileName);
            $path = storage_path('app/');
            $fileToProcess = $path . $folder . DIRECTORY_SEPARATOR . $fileName;

            if (($handle = fopen($fileToProcess, "r")) !== FALSE) {
                $rowNumber = 0;
                while (($data = fgetcsv($handle, 10000, ",")) !== FALSE) {
                    if ($rowNumber==0) {
                        $rowNumber++;
                        continue; // skip headers
                    }
                    $data = array_map(function($e) { return rtrim($e, "\n\r"); }, $data);
                    $dataFinal = [];
                    foreach ($data as $k => $field) {

                        $field = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $field);
                        $field = preg_replace('/\s+/S', " ", $field);
                        $field = str_replace(array("\r\n", "\r", "\n", "\t"), ' ', $field);
                        $field = trim(preg_replace("/(\s*[\r\n]+\s*|\s+)/", ' ', $field));
                        $data[$k] = $field;

                    }
                    $dataFinal[] = $data;
                    foreach ($fieldsForThisTable['fields'] as $field) {
                        //dd($field,$fieldsForThisTable['isStudent']);
                        $dataToSave = [
                            'teacher_id' => null,
                            'student_id' => $data[$fieldsForThisTable['isStudent']],
                            'cycle_id' => $cycle->id,
                            'table_id' => $tableId,
                            'field_id' => $field['fieldId'],
                            'row_number' => $rowNumber,
                            'field_value' => $data[$field['colNumber']],
                            'created_by' => Auth::id(),
                            'action' => 'uploaded',
                        ];
                        $this->create($dataToSave);
                    }
                    $rowNumber++;
                    //var_dump($data);
                }
                $dataLog = [
                    'cycle_id' => $cycle->id,
                    'table_id' => $tableId,
                    'total_records' => $rowNumber,
                    'file_name' => $folder . $fileName,
                    'file_contents' => json_encode($dataFinal),
                    'uploaded_by' => Auth::id(),
                ];
                UploadFilesLog::create($dataLog);
            }
            unlink($fileToProcess);

        }
    }
}
