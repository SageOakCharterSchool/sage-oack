<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use NunoMaduro\Collision\ConsoleColor;

class ConsolidateColor extends Model
{
    use HasFactory;

    protected $perPage = 200;

    protected $table = "consolidate_colors";
    protected $fillable = [
        'cycle_id',
        'column_name',
        'value',
        'color',
        'created_by',
    ];

    protected function cloneColorssIntoNewCycle($cycleFrom, $cycleTo)
    {
        $this->where("cycle_id", $cycleTo)->delete(); // remove all tables for new cycle
        $colors = $this->where("cycle_id", $cycleFrom)
            ->get();
        foreach ($colors as $row) {
            $newColor = $row->replicate();
            $newColor->cycle_id = $cycleTo;
            $newColor->save();
        }
    }
}
