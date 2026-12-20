<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Navbar_Controller extends Controller
{
    public function navbar()
    {
        return view('adminlte/partial/navbar', Surat::unreadNavbarData());
    }

    public function getSuratCount()
    {
        return response()->json(Surat::unreadCounts());
    }

    public function markNotificationAsRead(Request $request)
    {
        $notificationId = $request->input('id');
        $notification = Surat::find($notificationId);

        if (! $notification) {
            return response()->json(['success' => false, 'message' => 'Notification not found'], 404);
        }

        $user = Auth::user();
        if ($user && ($user->isAdmin() || (int) $notification->user_id === (int) $user->id)) {
            $notification->is_read = true;
            $notification->save();

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
    }
}
