<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ConsolidateColor;
use App\Models\Equivalences;

class CreateConsolidateColors extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ConsolidateColor::truncate();
        $columns[]['column_Q'] = ['Mid or Above Grade Level',	'#0000FF'];
        $columns[]['column_Q'] = ['Early On Grade Level',	'#008000'];
        $columns[]['column_Q'] = ['1 Grade Level Below',	'#FFFF00'];
        $columns[]['column_Q'] = ['2 Grade Levels Below',	'#FF0000'];
        $columns[]['column_Q'] = ['3 or More Grade Levels Below',	'#FF0000'];
        // Iready relative
        $columns[]['column_T'] = ['Mid or Above Grade Level',	'#0000FF'];
        $columns[]['column_T'] = ['Early On Grade Level',	'#008000'];
        $columns[]['column_T'] = ['1 Grade Level Below',	'#FFFF00'];
        $columns[]['column_T'] = ['2 Grade Levels Below',	'#FF0000'];
        $columns[]['column_T'] = ['3 or More Grade Levels Below',	'#FF0000'];
        // Iready relative
        $columns[]['column_W'] = ['Mid or Above Grade Level',	'#0000FF'];
        $columns[]['column_W'] = ['Early On Grade Level',	'#008000'];
        $columns[]['column_W'] = ['1 Grade Level Below',	'#FFFF00'];
        $columns[]['column_W'] = ['2 Grade Levels Below',	'#FF0000'];
        $columns[]['column_W'] = ['3 or More Grade Levels Below',	'#FF0000'];
        // Iready relative
        $columns[]['column_Z'] = ['Mid or Above Grade Level',	'#0000FF'];
        $columns[]['column_Z'] = ['Early On Grade Level',	'#008000'];
        $columns[]['column_Z'] = ['1 Grade Level Below',	'#FFFF00'];
        $columns[]['column_Z'] = ['2 Grade Levels Below',	'#FF0000'];
        $columns[]['column_Z'] = ['3 or More Grade Levels Below',	'#FF0000'];
        // Iready relative
        $columns[]['column_BG'] = ['Mid or Above Grade Level',	'#0000FF'];
        $columns[]['column_BG'] = ['Early On Grade Level',	'#008000'];
        $columns[]['column_BG'] = ['1 Grade Level Below',	'#FFFF00'];
        $columns[]['column_BG'] = ['2 Grade Levels Below',	'#FF0000'];
        $columns[]['column_BG'] = ['3 or More Grade Levels Below',	'#FF0000'];
        // Iready relative
        $columns[]['column_BH'] = ['Mid or Above Grade Level',	'#0000FF'];
        $columns[]['column_BH'] = ['Early On Grade Level',	'#008000'];
        $columns[]['column_BH'] = ['1 Grade Level Below',	'#FFFF00'];
        $columns[]['column_BH'] = ['2 Grade Levels Below',	'#FF0000'];
        $columns[]['column_BH'] = ['3 or More Grade Levels Below',	'#FF0000'];
        // Iready relative
        $columns[]['column_BI'] = ['Mid or Above Grade Level',	'#0000FF'];
        $columns[]['column_BI'] = ['Early On Grade Level',	'#008000'];
        $columns[]['column_BI'] = ['1 Grade Level Below',	'#FFFF00'];
        $columns[]['column_BI'] = ['2 Grade Levels Below',	'#FF0000'];
        $columns[]['column_BI'] = ['3 or More Grade Levels Below',	'#FF0000'];
        // Iready relative
        $columns[]['column_BJ'] = ['Mid or Above Grade Level',	'#0000FF'];
        $columns[]['column_BJ'] = ['Early On Grade Level',	'#008000'];
        $columns[]['column_BJ'] = ['1 Grade Level Below',	'#FFFF00'];
        $columns[]['column_BJ'] = ['2 Grade Levels Below',	'#FF0000'];
        $columns[]['column_BJ'] = ['3 or More Grade Levels Below',	'#FF0000'];
        // Iready relative
        $columns[]['column_BK'] = ['Mid or Above Grade Level',	'#0000FF'];
        $columns[]['column_BK'] = ['Early On Grade Level',	'#008000'];
        $columns[]['column_BK'] = ['1 Grade Level Below',	'#FFFF00'];
        $columns[]['column_BK'] = ['2 Grade Levels Below',	'#FF0000'];
        $columns[]['column_BK'] = ['3 or More Grade Levels Below',	'#FF0000'];
        // Iready relative
        $columns[]['column_BL'] = ['Mid or Above Grade Level',	'#0000FF'];
        $columns[]['column_BL'] = ['Early On Grade Level',	'#008000'];
        $columns[]['column_BL'] = ['1 Grade Level Below',	'#FFFF00'];
        $columns[]['column_BL'] = ['2 Grade Levels Below',	'#FF0000'];
        $columns[]['column_BL'] = ['3 or More Grade Levels Below',	'#FF0000'];
        // Iready relative
        $columns[]['column_BM'] = ['Mid or Above Grade Level',	'#0000FF'];
        $columns[]['column_BM'] = ['Early On Grade Level',	'#008000'];
        $columns[]['column_BM'] = ['1 Grade Level Below',	'#FFFF00'];
        $columns[]['column_BM'] = ['2 Grade Levels Below',	'#FF0000'];
        $columns[]['column_BM'] = ['3 or More Grade Levels Below',	'#FF0000'];
        // Iready relative
        $columns[]['column_BN'] = ['Mid or Above Grade Level',	'#0000FF'];
        $columns[]['column_BN'] = ['Early On Grade Level',	'#008000'];
        $columns[]['column_BN'] = ['1 Grade Level Below',	'#FFFF00'];
        $columns[]['column_BN'] = ['2 Grade Levels Below',	'#FF0000'];
        $columns[]['column_BN'] = ['3 or More Grade Levels Below',	'#FF0000'];
        // Iready relative
        $columns[]['column_BO'] = ['Mid or Above Grade Level',	'#0000FF'];
        $columns[]['column_BO'] = ['Early On Grade Level',	'#008000'];
        $columns[]['column_BO'] = ['1 Grade Level Below',	'#FFFF00'];
        $columns[]['column_BO'] = ['2 Grade Levels Below',	'#FF0000'];
        $columns[]['column_BO'] = ['3 or More Grade Levels Below',	'#FF0000'];
        // Iready relative
        $columns[]['column_AC'] = ['Mid or Above Grade Level',	'#0000FF'];
        $columns[]['column_AC'] = ['Early On Grade Level',	'#008000'];
        $columns[]['column_AC'] = ['1 Grade Level Below',	'#FFFF00'];
        $columns[]['column_AC'] = ['2 Grade Levels Below',	'#FF0000'];
        $columns[]['column_AC'] = ['3 or More Grade Levels Below',	'#FF0000'];
        // Iready relative
        $columns[]['column_AF'] = ['Mid or Above Grade Level',	'#0000FF'];
        $columns[]['column_AF'] = ['Early On Grade Level',	'#008000'];
        $columns[]['column_AF'] = ['1 Grade Level Below',	'#FFFF00'];
        $columns[]['column_AF'] = ['2 Grade Levels Below',	'#FF0000'];
        $columns[]['column_AF'] = ['3 or More Grade Levels Below',	'#FF0000'];
        // Caaspp
        $columns[]['column_N'] = ['4',	'#0000FF'];
        $columns[]['column_N'] = ['3',	'#008000'];
        $columns[]['column_N'] = ['2',	'#FFFF00'];
        $columns[]['column_N'] = ['1',	'#FF0000'];
        // Caaspp
        $columns[]['column_O'] = ['4',	'#0000FF'];
        $columns[]['column_O'] = ['3',	'#008000'];
        $columns[]['column_O'] = ['2',	'#FFFF00'];
        $columns[]['column_O'] = ['1',	'#FF0000'];
        // Caaspp
        $columns[]['column_Q'] = ['4',	'#0000FF'];
        $columns[]['column_Q'] = ['3',	'#008000'];
        $columns[]['column_Q'] = ['2',	'#FFFF00'];
        $columns[]['column_Q'] = ['1',	'#FF0000'];
        // Caaspp
        $columns[]['column_R'] = ['4',	'#0000FF'];
        $columns[]['column_R'] = ['3',	'#008000'];
        $columns[]['column_R'] = ['2',	'#FFFF00'];
        $columns[]['column_R'] = ['1',	'#FF0000'];
        // EasyCBM
        $columns[]['column_AP'] = ['Low',	'#008000'];
        $columns[]['column_AP'] = ['Some',	'#FFFF00'];
        $columns[]['column_AP'] = ['High',	'#FF0000'];
        // EasyCBM
        $columns[]['column_AQ'] = ['Low',	'#008000'];
        $columns[]['column_AQ'] = ['Some',	'#FFFF00'];
        $columns[]['column_AQ'] = ['High',	'#FF0000'];
        // EasyCBM
        $columns[]['column_AS'] = ['Low',	'#008000'];
        $columns[]['column_AS'] = ['Some',	'#FFFF00'];
        $columns[]['column_AS'] = ['High',	'#FF0000'];
        // EasyCBM
        $columns[]['column_AT'] = ['Low',	'#008000'];
        $columns[]['column_AT'] = ['Some',	'#FFFF00'];
        $columns[]['column_AT'] = ['High',	'#FF0000'];
        // Elpac
        $columns[]['column_BF'] = ['4- Well Developed',	'#0000FF'];
        $columns[]['column_BF'] = ['3- Moderately Developed',	'#008000'];
        $columns[]['column_BF'] = ['2- Somewhat Developed',	'#FFFF00'];
        $columns[]['column_BF'] = ['1- Beginning to Develop',	'#FF0000'];
        $columns[]['column_BF'] = ['3-ALT Sufficient',	'#008000'];
        $columns[]['column_BF'] = ['2-ALT Intermediate',	'#FFFF00'];



        foreach ($columns as $column) {
            foreach ($column as $k => $color)
            $data = [
                'cycle_id' => 10,
                'column_name' => $k,
                'value' => $color[0],
                'background_color' => $color[1],
                'color' => "#000000",
                'created_by' => 1,
            ];
            ConsolidateColor::create($data);
        }

        $equivalencesColumns = [
            'column_U',
            'column_X',
            'column_AA',
            'column_AD',
            'column_AJ',
        ];

        $equivalences = Equivalences::get();
        foreach ($equivalencesColumns as $column) {
            foreach ($equivalences as $equivalence) {
                $data = [
                    'cycle_id' => 10,
                    'column_name' => $column,
                    'value' => $equivalence->value,
                    'background_color' => "#000000",
                    'color' => "#ffffff",
                    'created_by' => 1,
                ];
                //ConsolidateColor::create($data);
            }
        }
    }
}
