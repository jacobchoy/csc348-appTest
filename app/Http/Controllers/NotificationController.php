<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $notifications = $request->user()->notifications()->paginate(10);

        // opening the page counts as reading them
        $request->user()->unreadNotifications->markAsRead();

        return view('notifications.index', compact('notifications'));
    }
}
