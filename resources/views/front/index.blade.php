@extends('front.layouts.auth')

@section('title', 'مرحبا بك في نظام GADIS')

@section('content')
<div class="auth-card p-4">
    <div class="text-center mb-4">
        <img src="{{ asset('assets/images/gaids1.png') }}" alt="GADIS Logo" class="mb-3" style="max-width: 160px;">
        <h2 class="fw-bold">نظام إدارة المساعدات</h2>
        <p class="text-secondary">اختر نوع الدخول لتسجيل الدخول بإدارة الجهات والأفراد</p>
    </div>
    <div class="d-grid gap-3 hero-buttons">
        <a href="{{ route('admin.login') }}" class="btn btn-primary btn-lg">
            <i class="fas fa-user-shield me-2"></i> تسجيل دخول الآدمن
        </a>
        <a href="{{ route('donor.login') }}" class="btn btn-success btn-lg">
            <i class="fas fa-hand-holding-heart me-2"></i> تسجيل دخول المتبرع
        </a>
        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg">
            <i class="fas fa-user-friends me-2"></i> تسجيل دخول المستفيد
        </a>
    </div>
</div>
@endsection
