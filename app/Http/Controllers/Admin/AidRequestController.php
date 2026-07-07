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
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = AidRequest::with(['user', 'aidType']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $aidRequests = $query->latest()->paginate(10)->withQueryString();

        return view('front.admin.aid-requests', compact('aidRequests'));
    }

    /**
     * Update the status of the specified resource in storage.
     */
    public function updateStatus(Request $request, string $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        $aidRequest = AidRequest::findOrFail($id);
        $oldStatus = $aidRequest->status;
        $newStatus = $request->status;

        if ($oldStatus === $newStatus) {
            return redirect()->back()->with('info', 'الطلب يحمل هذه الحالة بالفعل.');
        }

        $aidRequest->update([
            'status' => $newStatus,
        ]);

        $actionDetails = 'تم ' . ($newStatus === 'approved' ? 'قبول' : 'رفض') . ' طلب مساعدة للمستفيد: ' . ($aidRequest->user->first_name ?? $aidRequest->user->email);

        Activity::create([
            'user_id' => Auth::id(),
            'action' => 'تحديث حالة طلب المساعدة',
            'details' => $actionDetails,
        ]);

        if ($newStatus === 'approved' && $oldStatus !== 'approved') {
            AidRecord::create([
                'beneficiary_id' => $aidRequest->user_id,
                'aid_type_id' => $aidRequest->aid_type_id,
                'user_id' => Auth::id(),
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
