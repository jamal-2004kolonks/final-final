<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AidRequest;
use App\Models\AidRecord;
use App\Models\Activity;
use Illuminate\Support\Facades\Auth;

class AidRequestController extends Controller
{
    public function index(Request $request)
    {
        // get Aid and with the user and aid type
        $query = AidRequest::with(['user', 'aidType']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // pagenate the aids
        $aidRequests = $query->latest()->paginate(10)->withQueryString();

        // pass them to the admin aid requests
        return view('front.admin.aid-requests', compact('aidRequests'));
    }


    public function updateStatus(Request $request, string $id)
    {
        // validate the btn send approved or rejected
        $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        // get the aid request based on the id
        //اللي حصلنا عليه من فيو
        $aidRequest = AidRequest::findOrFail($id);
        // get the old status
        $oldStatus = $aidRequest->status;
        // the new status after the html aid-req mutate it
        $newStatus = $request->status;


        if ($oldStatus === $newStatus) {
            return redirect()->back()->with('info', 'الطلب يحمل هذه الحالة بالفعل.');
        }

        // update the aid req with the new status which we recive from the aid-req html
        $aidRequest->update([
            'status' => $newStatus,
        ]);

        // generate a msg
        $actionDetails = 'تم ' . ($newStatus === 'approved' ? 'قبول' : 'رفض') . ' طلب مساعدة للمستفيد: ' . ($aidRequest->user->first_name ?? $aidRequest->user->email);


        Activity::create([
            'user_id' => Auth::id(),
            'action' => 'تحديث حالة طلب المساعدة',
            'details' => $actionDetails,
        ]);

        if ($newStatus === 'approved' && $oldStatus !== 'approved') {
            // if the status of the request approved then
            // create an aid record
            AidRecord::create([
                'beneficiary_id' => $aidRequest->user_id,
                'aid_type_id' => $aidRequest->aid_type_id,
                'user_id' => Auth::id(), // admin
                'date' => now(),
                'quantity' => 1,
                'location' => 'تمت الموافقة من لوحة الإدارة',
                'notes' => 'تم إنشاؤه تلقائياً من طلب المساعدة رقم #' . $aidRequest->id . '. ' . $aidRequest->notes,
            ]);

            return redirect()->back()->with('success', 'تم قبول الطلب وإنشاء سجل مساعدة للمستفيد بنجاح.');
        }

        return redirect()->back()->with('success', 'تم تحديث حالة الطلب إلى ' . ($newStatus === 'approved' ? 'مقبول' : 'مرفوض') . ' بنجاح.');
    }
}
