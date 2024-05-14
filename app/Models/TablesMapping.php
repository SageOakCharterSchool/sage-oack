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

}
