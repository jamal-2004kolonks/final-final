@extends('front.layouts.auth')

@section('title', 'تسجيل متبرع جديد')

@section('content')
<div class="auth-card p-4">
    <div class="text-center mb-4">
        <img src="{{ asset('assets/images/gaids1.png') }}" alt="GADIS Logo" class="mb-3" style="max-width: 140px;">
        <h3 class="fw-bold">انشاء حساب متبرع</h3>
        <p class="text-secondary">املأ البيانات التالية لإنشاء حساب جديد.</p>
    </div>
    <form method="POST" action="{{ route('donor.register') }}" class="needs-validation" novalidate>
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">الاسم الكامل</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="أحمد محمد" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @else
                <div class="invalid-feedback">يرجى إدخال الاسم الكامل.</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">البريد الإلكتروني</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="donor@example.com" required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @else
                <div class="invalid-feedback">يرجى إدخال البريد الإلكتروني.</div>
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
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="••••••••" required>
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
        <button type="submit" class="btn btn-success w-100">إنشاء الحساب</button>
    </form>
    <div class="text-center mt-4">
        <a href="{{ route('donor.login') }}" class="text-decoration-none">لديك حساب بالفعل؟ تسجيل الدخول</a>
    </div>
</div>
@endsection
