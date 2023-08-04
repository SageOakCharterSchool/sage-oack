<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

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
}
