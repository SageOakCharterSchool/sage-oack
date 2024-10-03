<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class TablesMapping extends Model
{
    use HasFactory;
    protected $table = 'tables_mappings';
    protected $fillable = [
        'cycle_id',
        'table_id',
        'column',
        'column_title',
        'is_student_id',
        'created_by',
    ];

    public function __construct()
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');
    }

    protected function getFieldsForTable($cycleId,$tableId) {
        $fields = [];
        $rows = $this->where("cycle_id",$cycleId)
                    ->where("table_id",$tableId)
                    ->orderBy("id")
                    ->get();
        $col = 0;
        $isStudent = 0;
        foreach ($rows as $row) {
            if ($row->is_student_id == 1) {
                $isStudent = $col;
            }
            $fields[$row->column] = [
                'fieldId' => $row->id,
                'colNumber' => $col++,
            ];
        }
        return compact('fields','isStudent');
    }

    protected function cloneFieldsIntoClonedTable($cycleFrom,$cycleTo,$tableId) {
        $rows = $this->where("cycle_id",(int)$cycleFrom)
                    ->where("table_id",(int)$tableId)
                    ->orderBy("id")
                    ->get();
        //dd($cycleFrom,$cycleTo,$tableId,$rows);
        foreach ($rows as $row) {
            $newField = $row->replicate();
            $newField->cycle_id = (int)$cycleTo;
            $newField->save();
        }
    }

    protected function buildAlphaColumns():array {
        $startColumn = 'A';
        $endColumn = 'ZZ';
        ++$endColumn;
        $columnArray = [];
        for($column = $startColumn; $column != $endColumn; ++$column) {
            $columnArray[] = $column;
        }
        return $columnArray;
    }

    protected function buildFieldsFromFirstRow($cycleId,$tableId,$firstRow,$request) {
        $this->where("cycle_id",$cycleId)
                    ->where("table_id",$tableId)
                    ->delete();
        $alphaColName = $this->buildAlphaColumns();

        $fieldsForThisTableFromUpload = [];
        //dd($request->all(),$request->student_id_cell_nam);
        foreach ($firstRow as $k => $row) {
            $data = [
                'cycle_id' => $cycleId,
                'table_id' => $tableId,
                'column' => "Column_".$alphaColName[$k],
                'column_title' => $row,
                'is_student_id' => ($alphaColName[$k]==strtoupper($request->student_id_cell_name))?1:0,
                'created_by' => \Auth::user()->id,
            ];
            TablesMapping::create($data);
        }
        $fieldsForThisTableFromUpload = $this->getFieldsForTable($cycleId,$tableId);
        return $fieldsForThisTableFromUpload;


    }

}
