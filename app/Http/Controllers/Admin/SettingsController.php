<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class SettingsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        return view('front.admin.settings', ['user' => $user]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        // If password fields are present, handle password change
        if ($request->filled('current_password') || $request->filled('password')) {
            $validator = Validator::make($request->all(), [
                'current_password' => ['required'],
                'password' => ['required', 'confirmed', 'min:8'],
            ], [
                'current_password.required' => 'كلمة المرور الحالية مطلوبة.',
                'password.required' => 'كلمة المرور الجديدة مطلوبة.',
                'password.confirmed' => 'تأكيد كلمة المرور غير متطابق.',
                'password.min' => 'كلمة المرور يجب أن تكون على الأقل 8 أحرف.',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator);
            }

            if (! Hash::check($request->input('current_password'), $user->password)) {
                return redirect()->back()->withErrors(['current_password' => 'كلمة المرور الحالية غير صحيحة.']);
            }

            $user->password = Hash::make($request->input('password'));
            $user->save();

            Activity::create([
                'user_id' => auth()->id(),
                'action' => 'تغيير كلمة المرور',
                'details' => 'قام المستخدم بتحديث كلمة المرور الخاصة به.',
            ]);

            return redirect()->back()->with('success', 'تم تحديث كلمة المرور بنجاح.');
        }

        // Otherwise update profile fields
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user->first_name = explode(' ', $request->input('name'))[0];
        $user->fourth_name = implode(' ', array_slice(explode(' ', $request->input('name')), 1));
        $user->email = $request->input('email');
        $user->phone = $request->input('phone');
        $user->save();

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'تحديث الإعدادات الشخصية',
            'details' => 'قام المستخدم بتحديث بياناته الشخصية.',
        ]);

        return redirect()->back()->with('success', 'تم حفظ الإعدادات بنجاح.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
