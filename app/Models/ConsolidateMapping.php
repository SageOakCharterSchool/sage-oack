<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConsolidateMapping extends Model
{
    use HasFactory;

    use HasFactory;
    protected $table = 'consolidate_mappings';
    protected $perPage = 200;
    protected $fillable = [
        'cycle_id',
        'screen_sort',
        'column_name',
        'column_description',
        'table_source',
        'field_source',
        'is_formulated',
        'formula_id',
        'created_by',
    ];

    static function getFieldSource($fieldId) {
        $cycle = Cycle::getCurrentCycle();

        $sql = "SELECT tables_mappings.id, concat(master_tables.table_alias, '-> ',tables_mappings.column, ' -> ' , tables_mappings.column_title) as field_name FROM tables_mappings join master_tables ON master_tables.id = tables_mappings.table_id
            where tables_mappings.id = ?
            ORDER BY master_tables.table_name, tables_mappings.id ";
        $rows = \DB::select($sql,[$fieldId]);
        if (!empty($rows)) {
            //dd($rows);
        }
        return (empty($rows) ? "" : $rows[0]->field_name);
        //dd($rows);
    }

    protected function getTableFields() {
        $cycle = Cycle::getCurrentCycle();
        $sql = "SELECT tables_mappings.id, concat(master_tables.table_alias, '-> ',tables_mappings.column, ' -> ' , tables_mappings.column_title) as field_name FROM tables_mappings join master_tables ON master_tables.id = tables_mappings.table_id
            where tables_mappings.cycle_id = ?
            ORDER BY master_tables.table_name, tables_mappings.id";
        $fieldsToSelect = \DB::select($sql,[$cycle->id]);
        return $fieldsToSelect;
    }

    protected function getOnlyConsolidatedTableFields() {
        $cycle = Cycle::getCurrentCycle();
        $rows = $this->where("cycle_id",$cycle->id);

        $sql = "SELECT concat('Consolidated -> ', column_name, ' -> ', column_description) as field_name FROM
            consolidate_mappings
            where consolidate_mappings.cycle_id = ?
            ORDER BY consolidate_mappings.id";
        $fieldsToSelect = \DB::select($sql,[$cycle->id]);
        return $fieldsToSelect;
    }


}
