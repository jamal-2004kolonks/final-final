<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use App\Notifications\SystemNotification;
use Illuminate\Support\Facades\Validator;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('front.auth.user-register');
    }

    public function donorCreate(): View
    {
        return view('front.auth.donor-register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'first_name' => ['required', 'string', 'max:255'],
            'national_id' => ['required', 'string', 'max:50', 'unique:users,national_id'],
            'phone' => ['required', 'string', 'max:30'],
            'password' => ['required', 'confirmed', 'min:8'],
        ], [
            'first_name.required' => 'الاسم الأول مطلوب.',
            'national_id.required' => 'رقم الهوية مطلوب.',
            'national_id.unique' => 'رقم الهوية مستخدم بالفعل.',
            'phone.required' => 'رقم الهاتف مطلوب.',
            'password.required' => 'كلمة المرور مطلوبة.',
            'password.confirmed' => 'تأكيد كلمة المرور غير متطابق.',
            'password.min' => 'كلمة المرور يجب أن تكون على الأقل 8 أحرف.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = User::create([
            'first_name' => $request->first_name,
            'second_name' => $request->second_name,
            'third_name' => $request->third_name,
            'fourth_name' => $request->fourth_name,
            'national_id' => $request->national_id,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'user',
            'status' => 'active',
        ]);

        Activity::create([
            'user_id' => $user->id,
            'action' => 'تسجيل مستفيد جديد',
            'details' => 'تم تسجيل مستفيد جديد بالهوية ' . $user->national_id,
        ]);

        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new SystemNotification('تسجيل جديد', 'تم تسجيل مستفيد جديد: ' . $user->first_name, ['user_id' => $user->id]));
        }

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('user.dashboard');
    }

     /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function donorStore(Request $request): RedirectResponse
    {
         $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30'],
            'password' => ['nullable', 'confirmed', 'min:8'],
        ], [
            'name.required' => 'الاسم مطلوب.',
            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.email' => 'صيغة البريد الإلكتروني غير صحيحة.',
            'email.unique' => 'البريد الإلكتروني مستخدم بالفعل.',
            'phone.required' => 'رقم الهاتف مطلوب.',
            'password.confirmed' => 'تأكيد كلمة المرور غير متطابق.',
            'password.min' => 'كلمة المرور يجب أن تكون على الأقل 8 أحرف.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
    
        $user = User::create([
            'first_name' => explode(' ', $request->name)[0],
            'fourth_name' => explode(' ', $request->name)[1] ?? '',
            'role' => 'donor',
            'status' => 'active',
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
        ]);

        Activity::create([
            'user_id' => $user->id,
            'action' => 'تسجيل متبرع جديد',
            'details' => 'تم تسجيل متبرع جديد بعنوان البريد ' . $user->email,
        ]);

        // notify admins about new registration
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new SystemNotification('تسجيل جديد', 'تم تسجيل متبرع جديد: ' . $user->email, ['user_id' => $user->id]));
        }

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('donor.dashboard', absolute: false));
    }
}
