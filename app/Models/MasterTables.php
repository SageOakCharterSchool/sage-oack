<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterTables extends Model
{
    use HasFactory;
    protected $table = 'master_tables';
    protected $fillable = [
        'cycle_id',
        'table_name',
        'created_by',
        'is_system',
        'allow_upload',
    ];

    protected function cloneTablesIntoNewCycle($cycleFrom, $cycleTo) {
        $this->where("cycle_id",$cycleTo)->delete(); // remove all tables for new cycle
        TablesMapping::where("cycle_id",$cycleTo)->delete(); // remove all fields for new cycle
        $tables = $this->where("cycle_id",$cycleFrom)
                        ->get();
        foreach ($tables as $table) {
            $newTable = $table->replicate();
            $newTable->cycle_id = $cycleTo;
            $newTable->save();
            TablesMapping::cloneFieldsIntoClonedTable($cycleFrom,$cycleTo,$table->id);
        }
    }

}
