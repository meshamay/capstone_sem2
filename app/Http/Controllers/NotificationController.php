<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function getUnreadNotifications()
    {
        $user = Auth::user();
        $notifications = $user->notifications()->where('read', false)->latest()->get();

        return response()->json($notifications);
    }

    public function markAsRead(Request $request)
    {
        $user = Auth::user();
        $user->notifications()->where('read', false)->update(['read' => true]);

        return response()->json(['success' => true]);
    }
}