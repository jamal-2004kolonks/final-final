<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\AidRecord;
use App\Models\AidType;
use App\Models\User;
use Illuminate\Http\Request;
use App\Notifications\SystemNotification;


class AidRecordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = AidRecord::with(['beneficiary', 'aidType', 'user']);

        if ($request->filled('query')) {
            $search = $request->input('query');
            $query->whereHas('beneficiary', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('first_name', 'like', "%{$search}%")
                        ->orWhere('second_name', 'like', "%{$search}%")
                        ->orWhere('third_name', 'like', "%{$search}%")
                        ->orWhere('fourth_name', 'like', "%{$search}%")
                        ->orWhere('national_id', 'like', "%{$search}%");
                });
            });
        }

        if ($request->filled('aid_type')) {
            $query->where('aid_type_id', $request->input('aid_type'));
        }

        $aidRecords = $query->orderBy('date', 'desc')
            ->paginate(15)
            ->withQueryString();

        $aidTypes = AidType::orderBy('name')->get();

        return view('front.admin.aid-record', compact('aidRecords', 'aidTypes'));
    }

    /**
     * Display a view for creating a new aid record.
     */
    public function create(Request $request)
    {
        $beneficiaries = User::where('role', 'user')
            ->orderBy('first_name')
            ->get();

        $aidTypes = AidType::orderBy('name')->get();

        return view('front.admin.aid-record-create', compact('beneficiaries', 'aidTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'beneficiary_id' => ['required', 'exists:users,id'],
            'aid_type' => ['required', 'exists:aid_types,id'],
            'amount' => ['required', 'numeric', 'min:0'],
            'delivery_date' => ['required', 'date'],
            'location' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ], [
            'beneficiary_id.required' => 'المستفيد مطلوب.',
            'beneficiary_id.exists' => 'المستفيد غير موجود.',
            'aid_type.required' => 'نوع المساعدة مطلوب.',
            'aid_type.exists' => 'نوع المساعدة غير صالح.',
            'amount.required' => 'الكمية أو القيمة مطلوبة.',
            'amount.numeric' => 'الكمية أو القيمة يجب أن تكون رقمية.',
            'delivery_date.required' => 'تاريخ التسليم مطلوب.',
            'delivery_date.date' => 'صيغة التاريخ غير صحيحة.',
            'location.max' => 'موقع التسليم يجب ألا يزيد عن 255 حرفًا.',
        ]);

        $aidRecord = AidRecord::create([
            'beneficiary_id' => $validated['beneficiary_id'],
            'aid_type_id' => $validated['aid_type'],
            'user_id' => auth()->user()->id,
            'quantity' => $validated['amount'],
            'date' => $validated['delivery_date'],
            'location' => $validated['location'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'تسجيل مساعدة جديدة',
            'details' => 'تم تسجيل مساعدة جديدة للمستفيد برقم الهوية ' . $validated['beneficiary_id'] . '، الكمية: ' . $validated['amount'],
        ]);

        // notify admins about new aid record
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new SystemNotification('مساعدة جديدة', 'تم إضافة مساعدة جديدة للمستفيد رقم: ' . $validated['beneficiary_id'], ['aid_record' => true]));
        }

        return redirect()->route('admin.aid-record.index')->with('success', 'تم تسجيل المساعدة بنجاح.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
