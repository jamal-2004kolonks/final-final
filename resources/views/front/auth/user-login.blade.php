@extends('front.layouts.auth')

@section('title', 'دخول المستفيد')

@section('content')
<div class="auth-card p-4">
    <div class="text-center mb-4">
        <img src="{{ asset('assets/images/gaids1.png') }}" alt="GADIS Logo" class="mb-3" style="max-width: 140px;">
        <h3 class="fw-bold">دخول المستفيد</h3>
        <p class="text-secondary">سجّل الدخول لعرض حالة طلب المساعدة والمستحقات</p>
    </div>
    <form method="POST" action="{{ route('login') }}" class="needs-validation" novalidate>
        @csrf
        <div class="mb-3">
            <label for="national_id" class="form-label">رقم الهوية</label>
            <input type="text" class="form-control @error('national_id') is-invalid @enderror" id="national_id" name="national_id" placeholder="123456789" required value="{{ old('national_id') }}" inputmode="numeric" maxlength="9" minlength="9">
            <div class="invalid-feedback">{{ $errors->first('national_id') ?: 'يرجى إدخال رقم الهوية.' }}</div>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">كلمة المرور</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="••••••••" required minlength="8">
            <div class="invalid-feedback">{{ $errors->first('password') ?: 'يرجى إدخال كلمة المرور.' }}</div>
        </div>
        <button type="submit" class="btn btn-outline-primary w-100">تسجيل الدخول</button>
    </form>
    <div class="text-center mt-4">
        <a href="{{ route('register') }}" class="text-decoration-none">ليس لديك حساب؟ سجل الآن.</a>
    </div>
    <div class="text-center mt-4">
        <a href="{{ route('home') }}" class="text-decoration-none"><i class="fas fa-arrow-left me-2"></i>العودة إلى الصفحة الرئيسية</a>
    </div>

</div>
@endsection
