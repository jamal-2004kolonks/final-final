<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('front.auth.user-login');
    }

    public function donorCreate(): View
    {
        return view('front.auth.donor-login');
    }

    public function adminCreate(): View
    {
        return view('front.auth.admin-login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(Request $request): RedirectResponse
    {

        $validator = Validator::make($request->all(), [
            'national_id' => 'required|digits:9|exists:users,national_id',
            'password' => 'required|string|min:8',
        ], [
            'national_id.required' => 'رقم الهوية مطلوب.',
            'national_id.digits' => 'رقم الهوية يجب أن يكون 9 أرقام بالضبط.',
            'national_id.exists' => 'رقم الهوية غير موجود.',
            'password.required' => 'كلمة المرور مطلوبة.',
            'password.min' => 'كلمة المرور يجب أن تكون على الأقل 8 أحرف.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // dd($validator);

        if (!Auth::attempt(['national_id' => $request->national_id, 'password' => $request->password])) {
            return redirect()->back()
                ->withErrors(['login' => 'بيانات الدخول غير صحيحة.'])
                ->withInput();
        }

        $request->session()->regenerate();

        return redirect()->route('user.dashboard');
    }

     /**
     * Handle an incoming authentication request.
     */
    public function donorStore(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|exists:users,email',
            'password' => 'required|string|min:8',
        ], [
            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.exists' => 'البريد الإلكتروني غير موجود.',
            'password.required' => 'كلمة المرور مطلوبة.',
            'password.min' => 'كلمة المرور يجب أن تكون على الأقل 8 أحرف.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        if (!Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            return redirect()->back()
                ->withErrors(['login' => 'بيانات الدخول غير صحيحة.'])
                ->withInput();
        }

        $request->session()->regenerate();

        return redirect()->route('donor.dashboard');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function adminStore(Request $request): RedirectResponse
    {

        $validator = Validator::make($request->all(), [
            'email' => 'required|exists:users,email',
            'password' => 'required|string|min:8',
        ], [
            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.exists' => 'البريد الإلكتروني غير موجود.',
            'password.required' => 'كلمة المرور مطلوبة.',
            'password.min' => 'كلمة المرور يجب أن تكون على الأقل 8 أحرف.',
        ]);

        // dd(bcrypt(123456789));
        // dd($request->all());

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        if (!Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            return redirect()->back()
                ->withErrors(['login' => 'بيانات الدخول غير صحيحة.'])
                ->withInput();
        }

        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
