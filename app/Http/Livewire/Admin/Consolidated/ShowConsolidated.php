<?php

namespace App\Http\Livewire\Admin\Consolidated;

use App\Models\Consolidated;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;
use App\Models\Cycle;
use Illuminate\Support\Facades\Auth;
use App\Helpers\LogActivity;
use App\Models\FileUploads;
use App\Models\GlobalActions;

class ShowConsolidated extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    public $cycleId;
    public $studentId;
    public $encId;
    public $search = "";
    public $plainId = "";
    public $encryptedSearch = "";
    public $counts = [];
    public $modal_open = false;


    public function showStudentCounts($consolidatedId) {


        LogActivity::addToLog('View Student Counts');
        $allTablesPerStudent = [];
        $cycle = Cycle::getCurrentCycle();
        if ($cycle) {
            if (\Auth::user()->role_as == 1 || \Auth::user()->role_as == 3) {
                $consolidated = Consolidated::where('cycle_id',$cycle->id)
                        ->where('id',$consolidatedId)
                        ->first();
            } else {
                $consolidated = Consolidated::where('cycle_id',$cycle->id)
                        ->where('id',$consolidatedId)
                        ->where('teacher_id',\Auth::user()->getTeacherId())
                        ->first();
            }
            if ($consolidated) {
                $this->studentId = $consolidated->student_id;
                $result = FileUploads::generateReport($consolidated->id);

                foreach ($result[0] as $k => $table) {
                    $this->counts[$k] = ($table) ? "ok" : "no records";
                }


            }
        }

    }

    public function closeShowCountsModal() {
        $this->counts = null;
        $this->studentId = null;
    }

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
            if (\Auth::user()->role_as == 1 || \Auth::user()->role_as == 3) {
                $rows = Consolidated::where('cycle_id',$this->cycleId)
                      ->where(function($query)
                        {
                            $query->where('student_id','like','%' . $this->plainId . '%')
                                ->orWhere('teacher_id','like','%' . $this->plainId . '%')
                                ->orWhere('column_b','like','%' . $this->plainId . '%')
                                ->orWhere('column_c','like','%' . $this->plainId . '%');
                            //$query->orWhere('teacher_id','like','%' . $this->plainId . '%');
                                // ->orWhere('column_b','like','%' . $this->encryptedSearch . '%')
                                // ->orWhere('column_c','like','%' . $this->encryptedSearch . '%');
                        })
                        ->orderBy('column_b','DESC')->paginate(50);
            } else {
                $rows = Consolidated::where('cycle_id',$this->cycleId)
                            ->where('teacher_id',\Auth::user()->getTeacherId())
                            ->where(function($query)
                            {
                                $query->where('student_id','like','%' . $this->plainId . '%')
                                    ->orWhere('column_b','like','%' . $this->plainId . '%')
                                    ->orWhere('column_c','like','%' . $this->plainId . '%');
                                    // ->orWhere('column_b','like','%' . $this->encryptedSearch . '%')
                                    // ->orWhere('column_c','like','%' . $this->encryptedSearch . '%');
                            })
                            ->orderBy('column_b','DESC')->paginate(50);
            }
        } else {
            if (\Auth::user()->role_as == 1 || \Auth::user()->role_as == 3) {
                $rows = Consolidated::where('cycle_id',$this->cycleId)
                        ->where('student_id','<>','')
                        ->orderBy('column_b','DESC')->paginate(50);
            } else {
                //dd(\Auth::user()->getTeacherId());
                $rows = Consolidated::where('cycle_id',$this->cycleId)
                        ->where('student_id','<>','')
                        ->where('teacher_id',\Auth::user()->getTeacherId())
                        ->orderBy('column_b','DESC')->paginate(50);
            }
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
