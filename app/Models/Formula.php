<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Formula
 *
 * @property $id
 * @property $cycle_id
 * @property $formula_name
 * @property $formula_description
 * @property $formula
 * @property $created_by
 * @property $created_at
 * @property $updated_at
 *
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Formula extends Model
{

    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $table = 'formulas';
    protected $fillable = [
        'cycle_id',
        'formula_name',
        'formula_description',
        'formula',
        'created_by'
    ];

    protected function getFormulasToSelect($cycleId) {
        return $this->where('cycle_id',$cycleId)->pluck('formula_name','id');
    }

    protected function getFormulaName($formulaId) {
        $cycle = Cycle::getCurrentCycle();

        return $this->where('cycle_id',$cycle->id)
                    ->where('id',$formulaId)
                    ->first();

        //dd($rows);
    }


}
