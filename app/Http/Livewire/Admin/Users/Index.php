<?php

namespace App\Http\Livewire\Admin\Users;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;

class Index extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    public $userId;

    public function render()
    {
        $users = User::orderBy('id','DESC')->paginate(10);
        //dd($users);
        return view('livewire.admin.users.index', ['users' => $users]);
    }
}
