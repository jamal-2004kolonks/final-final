<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Activity;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Notifications\SystemNotification;

class BeneficiaryController extends Controller
{
    
    public function index(Request $request)
    {
        // get all users based on role
        $query = User::where('role', 'user');

        // if we have search query in request so filter the needed user based on this query
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('second_name', 'like', "%{$search}%")
                    ->orWhere('third_name', 'like', "%{$search}%")
                    ->orWhere('fourth_name', 'like', "%{$search}%")
                    ->orWhere('national_id', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // same as filtering the users using search but this for status
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // paginate to return the reponse with specific number of usrs
        $beneficiaries = $query->orderBy('created_at', 'desc')
            ->paginate(5)
            ->withQueryString();

        // then pass the beneficiraies to the view html to render them there
        return view('front.admin.beneficiaries', compact('beneficiaries'));
    }

    /**
     * Display a view for a new  resource.
     */
    public function create()
    {
        return view('front.admin.beneficiaries-create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'f_name' => ['required', 'string', 'max:255'],
            's_name' => ['required', 'string', 'max:255'],
            't_name' => ['nullable', 'string', 'max:255'],
            'l_name' => ['nullable', 'string', 'max:255'],
            'national_id' => ['required', 'string', 'max:50', 'unique:users,national_id'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'date_of_birth' => ['nullable', 'date'],
            'phone' => ['required', 'string', 'max:30'],
            'num_family' => ['nullable', 'integer', 'min:0'],
            'area' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'password' => ['required', 'confirmed', 'min:8'],
        ], [
            'f_name.required' => 'الاسم الأول مطلوب.',
            's_name.required' => 'الاسم الثاني مطلوب.',
            't_name.required' => 'الاسم الثالث مطلوب.',
            'l_name.required' => 'الاسم الرابع مطلوب.',
            'national_id.required' => 'رقم الهوية مطلوب.',
            'national_id.unique' => 'رقم الهوية مستخدم بالفعل.',
            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.email' => 'صيغة البريد الإلكتروني غير صحيحة.',
            'email.unique' => 'البريد الإلكتروني مستخدم بالفعل.',
            'phone.required' => 'رقم الهاتف مطلوب.',
            'password.required' => 'كلمة المرور مطلوبة.',
            'password.confirmed' => 'تأكيد كلمة المرور غير متطابق.',
            'password.min' => 'كلمة المرور يجب أن تكون على الأقل 8 أحرف.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = User::create([
            'first_name' => $request['f_name'],
            'second_name' => $request['s_name'],
            'third_name' => $request['t_name'],
            'fourth_name' => $request['l_name'],
            'national_id' => $request['national_id'],
            'email' => $request['email'],
            'birth_date' => $request['date_of_birth'] ?? null,
            'phone' => $request['phone'] ?? null,
            'password' => Hash::make($request['password']),
            'role' => 'user',
            'status' => 'active',
            'family_members' => $request['num_family'] ?? 1,
            'area' => $request['area'] ?? null,
            'address' => $request['address'] ?? null,
        ]);

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'إنشاء مستفيد جديد',
            'details' => 'تم إنشاء مستفيد جديد بالهوية ' . $user->national_id,
        ]);

        // notify all admins
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new SystemNotification('مستخدم جديد', 'تم تسجيل مستخدم جديد: ' . ($user->first_name ?? $user->email), ['user_id' => $user->id]));
        }

        return redirect()->back()->with('success', 'User created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $beneficiary = User::where('role', 'user')->findOrFail($id);

        return view('front.admin.beneficiaries-show', compact('beneficiary'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // get the user we need to update his info
        $beneficiary = User::where('role', 'user')->findOrFail($id);

        // then pass the user to the edit view using compact to render his info on the screen
        return view('front.admin.beneficiaries-edit', compact('beneficiary'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $beneficiary = User::where('role', 'user')->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'f_name' => ['required', 'string', 'max:255'],
            's_name' => ['required', 'string', 'max:255'],
            't_name' => ['nullable', 'string', 'max:255'],
            'l_name' => ['nullable', 'string', 'max:255'],
            'national_id' => ['required', 'string', 'max:50', 'unique:users,national_id,'.$beneficiary->id],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$beneficiary->id],
            'date_of_birth' => ['nullable', 'date'],
            'phone' => ['required', 'string', 'max:30'],
            'num_family' => ['nullable', 'integer', 'min:0'],
            'area' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'password' => ['nullable', 'confirmed', 'min:8'],
        ], [
            'f_name.required' => 'الاسم الأول مطلوب.',
            's_name.required' => 'الاسم الثاني مطلوب.',
            't_name.required' => 'الاسم الثالث مطلوب.',
            'l_name.required' => 'الاسم الرابع مطلوب.',
            'national_id.required' => 'رقم الهوية مطلوب.',
            'national_id.unique' => 'رقم الهوية مستخدم بالفعل.',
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

        $beneficiary->update([
            'first_name' => $request['f_name'],
            'second_name' => $request['s_name'],
            'third_name' => $request['t_name'],
            'fourth_name' => $request['l_name'],
            'national_id' => $request['national_id'],
            'email' => $request['email'],
            'birth_date' => $request['date_of_birth'] ?? null,
            'phone' => $request['phone'] ?? null,
            'family_members' => $request['num_family'] ?? 1,
            'area' => $request['area'] ?? null,
            'address' => $request['address'] ?? null,
        ]);

        if ($request->filled('password')) {
            $beneficiary->update(['password' => Hash::make($request['password'])]);
        }

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'تعديل بيانات مستفيد',
            'details' => 'تم تعديل بيانات المستفيد بالهوية ' . $beneficiary->national_id,
        ]);

        return redirect()->route('admin.benefictiary.index')->with('success', 'تم تحديث بيانات المستخدم بنجاح.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // get the user using his id
        $beneficiary = User::where('role', 'user')->findOrFail($id);
        // store the national id of the user to print msg after deleting him
        $nationalId = $beneficiary->national_id;

        // finally delete the user from the DB
        $beneficiary->delete();

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'حذف مستفيد',
            'details' => 'تم حذف المستفيد بالهوية ' . $nationalId,
        ]);

        return redirect()->route('admin.benefictiary.index')->with('success', "تم حذف المستخدم {$nationalId} بنجاح.");
    }
}
