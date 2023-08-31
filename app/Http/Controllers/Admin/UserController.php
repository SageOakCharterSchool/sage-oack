<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Helpers\LogActivity;

class UserController extends Controller
{
    public function index() {
        LogActivity::addToLog('index');
        return view('admin.users.index');
    }

    public function edit(User $user) {
        LogActivity::addToLog('edit user');
        return view('admin.users.edit',['user' => $user]);
    }

    public function update(Request $request, $userId) {
        LogActivity::addToLog('update user');
        $user = User::findOrFail($userId);
        $user->status = ($request->status);
        $user->role_as = ($request->role_as);
        $user->update();

        return redirect('admin/user')->with('message','User Updated Succesfully');

    }

}
