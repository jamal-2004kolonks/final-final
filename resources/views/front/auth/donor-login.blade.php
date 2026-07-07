@extends('front.layouts.auth')

@section('title', 'دخول المتبرع')

@section('content')
<div class="auth-card p-4">
    <div class="text-center mb-4">
        <img src="{{ asset('assets/images/gaids1.png') }}" alt="GADIS Logo" class="mb-3" style="max-width: 140px;">
        <h3 class="fw-bold">دخول المتبرع</h3>
        <p class="text-secondary">استخدم حساب المتبرع للوصول إلى لوحة التبرعات</p>
    </div>
    <form method="POST" action="{{ route('donor.login') }}" class="needs-validation" novalidate>
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">البريد الإلكتروني</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="donor@example.com" required>
            <div class="invalid-feedback">{{ $errors->first('email') ?: 'يرجى إدخال البريد الإلكتروني.' }}</div>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">كلمة المرور</label>
            <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required>
            <div class="invalid-feedback">{{ $errors->first('password') ?: 'يرجى إدخال كلمة المرور.' }}</div>
        </div>
        @if($errors->any())
            @foreach ( $errors->all() as $error )
                <div class="alert alert-danger">
                    {{ $error }}
                </div>
            @endforeach
        @endif
        <button type="submit" class="btn btn-success w-100">تسجيل الدخول</button>
    </form>
    <div class="text-center mt-4">
        <a href="{{ route('donor.register') }}" class="text-decoration-none">ليس لديك حساب؟ سجّل الآن</a>
    </div>
</div>
@endsection
