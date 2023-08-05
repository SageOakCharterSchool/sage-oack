<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class GlobalActions extends Model
{
    use HasFactory;

    protected function getModelNames(): array
    {
        $path = app_path('Models') . '/*.php';
        $models = collect(glob($path))->map(fn ($file) => basename($file, '.php'))->toArray();
        $modelsToExclude = [
            'User','LogActivity','FileUploads','Cycle','ActivityLogs','TeacherStudent','GlobalActions'
        ];

        $models = Arr::where($models, function ($value, $key) use($modelsToExclude) {
            if (!in_array($value, $modelsToExclude)){
                return $value;
            }
        });

        return $models;

    }

    protected function getNumOfFieldsExpected($table) {
        $tableColumnInfo = DB::select('SHOW FULL COLUMNS FROM '. $table);
        if ($table == "teacher_students") {
            $numOfColumns = count($tableColumnInfo) - 9; // remove ids
        } else {
            $numOfColumns = count($tableColumnInfo) - 7; // remove ids
        }
        return $numOfColumns;
    }

    protected function getModelsExpectedFields() {
        $models = $this->getModelNames();
        $modelDetails = [];
        $fieldsToRemove = ["created_by","student_id","teacher_id","cycle_id"];
        foreach ($models as $model) {
            $myModel = "\App\Models\\$model";
            $tmp = new $myModel;
            $table = $tmp->getTable();
            $modelDetails[$table]['model'] = $myModel;
            $attributes = $tmp->getFillable();
            $fields = array_flip($attributes);
            foreach ($fieldsToRemove as $fieldToRemove) {
                unset($fields[$fieldToRemove]);
            }
            $fullColumns = DB::select('SHOW FULL COLUMNS FROM '. $table);
            $fieldsInfo = [];
            foreach ($fields as $field => $val) {
                foreach ($fullColumns as $fullColumn) {
                    if ($fullColumn->Field == $field) {
                        $fieldsInfo[$field] = $fullColumn->Comment;
                        $modelDetails[$table]['fields'][$field] = $fullColumn->Comment;
                    }
                }
            }

        }
        return $modelDetails;
    }
}
