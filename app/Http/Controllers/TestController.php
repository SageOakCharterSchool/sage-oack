<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Mail;
use App\Mail\HelloEmail;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function sendEmail()
    {
        /**
         * Store a receiver email address to a variable.
         */

        $reveiverEmailAddress = "jmancera@gmail.com";

        Mail::to($reveiverEmailAddress)->send(new HelloEmail);


    }


}
