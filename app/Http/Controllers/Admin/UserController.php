<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Helpers\LogActivity;
use App\Models\Cycle;
use App\Models\MathList;
use App\Models\StudentList;
use App\Models\TeacherStudent;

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

    public function getUsersForTeacherFromFeeders(User $user) {
        $email = $user->email;
        $teacherStudent = TeacherStudent::where("email",$email)->first();
        if ($teacherStudent) {
            $cycle =  Cycle::getCurrentCycle();
            $teacherId = $teacherStudent->teacher_id;
            $studentListRows = StudentList::where('cycle_id',$cycle->id)
                    ->where('teacher_id',$teacherId)
                    ->get();

            $mathListRows =MathList::where('cycle_id',$cycle->id)
                    ->where('teacher_id',$teacherId)
                    ->get();
            return view('admin.users.show-students-teache-feed',
                [
                    'user' => $user,
                    'teacherId' => $teacherId,
                    'studentListRows' => $studentListRows,
                    'mathListRows' => $mathListRows
                ]
            );
        }
        return redirect('admin/user')->with('message','Teacher Not Found');

    }

}
