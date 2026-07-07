@extends('front.layouts.auth')

@section('title', 'دخول الآدمن')

@section('content')
<div class="auth-card p-4">
    <div class="text-center mb-4">
        <img src="{{ asset('assets/images/gaids1.png') }}" alt="GADIS Logo" class="mb-3" style="max-width: 140px;">
        <h3 class="fw-bold">دخول الآدمن</h3>
        <p class="text-secondary">أدخل بيانات حسابك للوصول إلى لوحة التحكم</p>
    </div>
    <form method="POST" action="{{ route('admin.login') }}" class="needs-validation" novalidate>
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">البريد الإلكتروني</label>
            <input style="direction: rtl" type="email" class="form-control" id="email" name="email" placeholder="admin@gadis.ps" required>
            <div class="invalid-feedback">{{ $errors->first('email') ?: 'يرجى إدخال البريد الإلكتروني.' }}</div>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">كلمة المرور</label>
            <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required>
            <div class="invalid-feedback">{{ $errors->first('password') ?: 'يرجى إدخال كلمة المرور.' }}</div>
        </div>
        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" id="remember" name="remember">
            <label class="form-check-label" for="remember">تذكرني</label>
        </div>
        <button type="submit" class="btn btn-primary w-100">تسجيل الدخول</button>
    </form>
    <div class="text-center mt-4">
        <a href="{{ route('home') }}" class="text-decoration-none"><i class="fas fa-arrow-left me-2"></i>العودة إلى الصفحة الرئيسية</a>
    </div>
</div>
@endsection
