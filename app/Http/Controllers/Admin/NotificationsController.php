<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

use Illuminate\Notifications\DatabaseNotification;

class NotificationsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();

        $notifications = [];
        if ($user) {
            $notifications = $user->notifications()->orderBy('created_at', 'desc')->get()->map(function (DatabaseNotification $n) {
                $data = (array) $n->data;
                return [
                    'id' => $n->id,
                    'title' => Arr::get($data, 'title', 'إشعار جديد'),
                    'message' => Arr::get($data, 'message', ''),
                    'time' => $n->created_at->diffForHumans(),
                    'status' => $n->read_at ? 'مقروء' : 'جديد',
                    'status_class' => $n->read_at ? 'secondary' : 'success',
                ];
            })->toArray();
        }

        return view('front.admin.notifications', compact('notifications'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function markAllRead(Request $request)
    {
        $user = auth()->user();
        if ($user) {
            $user->unreadNotifications->markAsRead();
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
