<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class NotificationController extends Controller
{
    public function index(Request $request){
        $userID = $request->query('user_id');
        $notifications = Notification::where('user_id', $userID)->get();

        return response()->json($notifications);
    }
}
