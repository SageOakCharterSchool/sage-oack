<?php

namespace App\Http\Controllers;

use App\Models\Formula;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\FormulaRequest;
use App\Models\ConsolidateMapping;
use App\Models\Cycle;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class FormulaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $cycle = Cycle::getCurrentCycle();
        $formulas = Formula::where('cycle_id',$cycle->id)
                        ->paginate();

        return view('formula.index', compact('formulas'))
            ->with('i', ($request->input('page', 1) - 1) * $formulas->perPage());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {

        $string = '{remove:"Independent Study - "}:{select column name to return}';
        $values = preg_split('/({[^}]*})/', $string, 0, PREG_SPLIT_NO_EMPTY | PREG_SPLIT_DELIM_CAPTURE);
        //dd($values);
        //die();
        $formula = new Formula();
        $tmpVariables = ConsolidateMapping::getTableFields();
        $siteVariables = [];
        foreach ($tmpVariables as $row) {
            $siteVariables[] = "{" . $row->field_name . "}";
        }

        $siteOperations = [
            '{+}',
            '{-}',
            '{*}',
            '{/}',
            '{^}',
            '{remove:"Independent Study - "}:{place column name to return here}',
            '{remove:"Independent Student - "}:{place column name to return here}',
            '{columnACADEquivalences}:{place column name to evaluate}',
            '{getCaasppMath01}:{place column name to return here}',
            '{getCaasppReading02}:{place column name to return here}',
            '{getMultipleValues}:{place column name to return here}',
        ];
        //dd($siteVariables,$siteOperations);
        $cycle = Cycle::getCurrentCycle();
        return view('formula.create', compact('formula','cycle','siteOperations', 'siteVariables'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FormulaRequest $request): RedirectResponse
    {
        Formula::create($request->validated());

        return Redirect::route('formulas.index')
            ->with('success', 'Formula created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $cycle = Cycle::getCurrentCycle();
        $formula = Formula::where('id',$id)
                    ->where('cycle_id',$cycle->id)
                    ->first();

        return view('formula.show', compact('formula'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $tmpVariables = ConsolidateMapping::getTableFields();
        $siteVariables = [];
        foreach ($tmpVariables as $row) {
            $siteVariables[] = "{" . $row->field_name . "}";
        }

        $siteOperations = [
            '{+}',
            '{-}',
            '{*}',
            '{/}',
            '{^}',
            '{remove:"Independent Study - "}:{place column name to return here}',
            '{remove:"Independent Student - "}:{place column name to return here}',
            '{columnACADEquivalences}:{place column name to evaluate}',
            '{getCaasppMath01}:{place column name to return here}',
            '{getCaasppReading02}:{place column name to return here}',
            '{getMultipleValues}:{place column name to return here}',
        ];
        $cycle = Cycle::getCurrentCycle();
        $formula = Formula::where('id',$id)
                    ->where('cycle_id',$cycle->id)
                    ->first();

        return view('formula.edit', compact('formula','cycle','siteOperations', 'siteVariables'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(FormulaRequest $request, Formula $formula): RedirectResponse
    {
        $data = $request->validated();
        $formula->update($data);

        return Redirect::route('formulas.index')
            ->with('success', 'Formula updated successfully');
    }

    public function destroy($id): RedirectResponse
    {
        Formula::find($id)->delete();

        return Redirect::route('formulas.index')
            ->with('success', 'Formula deleted successfully');
    }
}
