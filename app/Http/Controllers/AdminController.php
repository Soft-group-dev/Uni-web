<?php

namespace App\Http\Controllers;

use App\Events\UstozCreateSent;
use App\Jobs\SendNotificationJob;
use App\Models\Grant;
use App\Models\Teacher;
use App\Models\User;
use App\Models\Ustoz;
use App\Notifications\UstozNotification;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

use Notification;

class AdminController extends Controller
{
   
    public function index()
    {
       $grants = Grant::count();
       $users = User::count();
       $teacher = Teacher::count();

        return view("back-end.dashboard.index",[

            'users'=> $users,
            'grants'=> $grants,
            'teacher'=> $teacher
        ]);
    }

    public function grantTable(){
        $grant = Grant::all();
        return view('back-end.Grant.index',[
            'grants'=> $grant
        ]);
    }

    
     



 
}
