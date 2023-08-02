<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Mail;
use App\Mail\HelloEmail;
use App\Models\TeacherStudent;

use Illuminate\Http\Request;

class TestController extends Controller
{

    public function testMe() {
        dd(\Auth::user()->getTeacherId);
        exit;
        $data = [
            'cycle_id' =>6,
            'teacher_id'=>15,
            'email' => 'jmancera@gmail.com',
            'name' => 'Javier Mancera',
            'students_list'=>'1234567890,1234567891',
            'created_by'=> '1',
        ];
        TeacherStudent::create($data);

    }
    public function sendEmail()
    {
        /**
         * Store a receiver email address to a variable.
         */


        $reveiverEmailAddress = "jmancera@gmail.com";

        Mail::to($reveiverEmailAddress)->send(new HelloEmail);


    }


}
