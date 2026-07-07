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
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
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
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Activity::create([
            'user_id' => $user->id,
            'action' => 'تسجيل مستخدم جديد',
            'details' => 'تم تسجيل مستخدم جديد بعنوان البريد ' . $user->email,
        ]);

        // notify admins about new registration
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new SystemNotification('تسجيل جديد', 'تم تسجيل مستخدم جديد: ' . $user->email, ['user_id' => $user->id]));
        }

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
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
