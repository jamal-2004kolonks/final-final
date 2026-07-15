@extends('front.layouts.auth')

@section('title', 'تسجيل مستفيد جديد')

@section('content')
<div class="auth-card p-4">
    <div class="text-center mb-4">
        <img src="{{ asset('assets/images/gaids1.png') }}" alt="GADIS Logo" class="mb-3" style="max-width: 140px;">
        <h3 class="fw-bold">إنشاء حساب مستفيد</h3>
        <p class="text-secondary">املأ البيانات التالية لإنشاء حساب جديد.</p>
    </div>
    <form method="POST" action="{{ route('register') }}" class="needs-validation" novalidate>
        @csrf

        <div class="mb-3">
            <label for="first_name" class="form-label">الاسم الأول</label>
            <input type="text" class="form-control @error('first_name') is-invalid @enderror" id="first_name" name="first_name" value="{{ old('first_name') }}" placeholder="أحمد" required>
            @error('first_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @else
                <div class="invalid-feedback">يرجى إدخال الاسم الأول.</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="second_name" class="form-label">الاسم الثاني</label>
            <input type="text" class="form-control @error('second_name') is-invalid @enderror" id="second_name" name="second_name" value="{{ old('second_name') }}" placeholder="محمد">
            @error('second_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="third_name" class="form-label">الاسم الثالث</label>
            <input type="text" class="form-control @error('third_name') is-invalid @enderror" id="third_name" name="third_name" value="{{ old('third_name') }}">
            @error('third_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="fourth_name" class="form-label">الاسم الرابع</label>
            <input type="text" class="form-control @error('fourth_name') is-invalid @enderror" id="fourth_name" name="fourth_name" value="{{ old('fourth_name') }}">
            @error('fourth_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="national_id" class="form-label">رقم الهوية</label>
            <input type="text" class="form-control @error('national_id') is-invalid @enderror" id="national_id" name="national_id" value="{{ old('national_id') }}" placeholder="123456789" inputmode="numeric" maxlength="9" minlength="9" required>
            @error('national_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @else
                <div class="invalid-feedback">يرجى إدخال رقم الهوية.</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="phone" class="form-label">رقم الهاتف</label>
            <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" placeholder="0591234567" required>
            @error('phone')
                <div class="invalid-feedback">{{ $message }}</div>
            @else
                <div class="invalid-feedback">يرجى إدخال رقم الهاتف.</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">كلمة المرور</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="••••••••" required minlength="8">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @else
                <div class="invalid-feedback">يرجى إدخال كلمة المرور.</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">تأكيد كلمة المرور</label>
            <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" id="password_confirmation" name="password_confirmation" placeholder="••••••••" required>
            @error('password_confirmation')
                <div class="invalid-feedback">{{ $message }}</div>
            @else
                <div class="invalid-feedback">يرجى تأكيد كلمة المرور.</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-outline-primary w-100">إنشاء الحساب</button>
    </form>
    <div class="text-center mt-4">
        <a href="{{ route('login') }}" class="text-decoration-none">لديك حساب بالفعل؟ تسجيل الدخول</a>
    </div>
    <div class="text-center mt-4">
        <a href="{{ route('home') }}" class="text-decoration-none"><i class="fas fa-arrow-left me-2"></i>العودة إلى الصفحة الرئيسية</a>
    </div>
</div>
@endsection
