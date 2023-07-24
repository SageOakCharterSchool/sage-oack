<?php

namespace App\Http\Livewire\Admin\Consolidated;

use App\Models\Consolidated;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;
use App\Models\Cycle;
use Illuminate\Support\Facades\Auth;

class ShowConsolidated extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    public $cycleId;
    public $encId;
    public $search = "";
    public $plainId = "";
    public $encryptedSearch = "";


    public function mount($urlslug = null)
    {
        $cycle = Cycle::getCurrentCycle();
        if (!$cycle) {
            $fileErrors = "No available cycle to run ";
            return redirect('admin/cycle')->with('error-message', $fileErrors);
        }
        $this->cycleId = $cycle->id;
    }

    public function render()
    {
        $this->plainId = "";
        $this->encryptedSearch = "";
        if (!empty($this->search)) {
            if (getenv("APP_ENV") == "PROD" || getenv("IS_TESTING")=="Y") {
                $this->plainId = (trim($this->search));
                $this->encryptedSearch = encrypt(trim($this->search));
            } else {
                $this->plainId = (trim($this->search));
                $this->encryptedSearch = (trim($this->search));
            }
            //dd($this->plainId,$this->encryptedSearch);
            $rows = Consolidated::where('cycle_id',$this->cycleId)
                      ->where(function($query)
                        {
                            $query->where('student_id','like','%' . $this->plainId . '%');
                                // ->orWhere('column_b','like','%' . $this->encryptedSearch . '%')
                                // ->orWhere('column_c','like','%' . $this->encryptedSearch . '%');
                        })
                        ->orderBy('column_b','DESC')->paginate(50);
        } else {
            $rows = Consolidated::where('cycle_id',$this->cycleId)
                        ->where('student_id','<>','')
                        ->orderBy('column_b','DESC')->paginate(50);
        }
        $tableColumnInfo = DB::select('SHOW FULL COLUMNS FROM consolidateds');


        //dd($tableColumnInfo);

        if (Auth::user()->role_as == 0) {
            return view('livewire.admin.consolidated.show-consolidated', ['rows' => $rows, 'headers'=> $tableColumnInfo])
                    ->layout('layouts.user');
        } else {
            return view('livewire.admin.consolidated.show-consolidated', ['rows' => $rows, 'headers'=> $tableColumnInfo])
                    ->layout('layouts.admin');
        }
    }
}
