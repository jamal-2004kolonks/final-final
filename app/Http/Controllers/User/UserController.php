<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AidRecord;
use App\Models\AidRequest;
use App\Models\AidType;
use App\Models\Activity;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $user = Auth::user();


        $aidRecords = AidRecord::where('beneficiary_id', $user->id)->latest('date')->get();
        $aidRequests = AidRequest::where('user_id', $user->id)->latest()->get();

        return view('front.user.dashboard', compact('aidRecords', 'aidRequests', 'user'));
    }

    public function editProfile()
    {
        $user = Auth::user();
        return view('front.user.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|max:30',
            'family_members' => 'required|integer|min:1',
            'area' => 'required|string|max:255',
            'address' => 'required|string|max:1000',
        ]);

        $user = Auth::user();
        $user->update([
            'phone' => $request->phone,
            'family_members' => $request->family_members,
            'area' => $request->area,
            'address' => $request->address,
        ]);

        Activity::create([
            'user_id' => $user->id,
            'action' => 'تحديث البيانات',
            'details' => 'قام المستفيد بتحديث بياناته الشخصية',
        ]);

        return redirect()->route('user.dashboard')->with('success', 'تم تحديث البيانات بنجاح.');
    }

    public function createRequest()
    {
        $aidTypes = AidType::all();
        return view('front.user.request-aid', compact('aidTypes'));
    }

    public function storeRequest(Request $request)
    {
        $request->validate([
            'aid_type_id' => 'required|exists:aid_types,id',
            'notes' => 'nullable|string|max:1000',
        ]);

        // جبنا اليوزر الفعال الان حسب التوكن
        $user = Auth::user();

        AidRequest::create([
            'user_id' => $user->id,
            'aid_type_id' => $request->aid_type_id,
            'status' => 'pending',
            'notes' => $request->notes,
        ]);

        Activity::create([
            'user_id' => $user->id,
            'action' => 'طلب مساعدة',
            'details' => 'قام المستفيد بتقديم طلب مساعدة جديد',
        ]);

        return redirect()->route('user.dashboard')->with('success', 'تم تقديم الطلب بنجاح وسيتم مراجعته.');
    }
}
