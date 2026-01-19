<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\FirebaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FCMController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        return view('push')->with([
            'fcm_token' => $user->fcm_token,
        ]);
    }

    public function saveToken(Request $request)
    {
        $request->validate([
            'fcm_token' => 'required|string',
        ]);

        Auth::user()->update([
            'fcm_token' => $request->fcm_token,
        ]);

        return response()->json(['success' => true]);
    }

    public function send(FirebaseService $firebase)
    {
        $user = Auth::user();

        if (!$user->fcm_token) {
            return back()->with('error', 'FCM token not found');
        }

        $firebase->sendNotification(
            $user->fcm_token,
            'Laravel 12 Web Push',
            'Push notification from web route 🚀'
        );


        return back()->with('success', 'Notification sent');
    }
}
