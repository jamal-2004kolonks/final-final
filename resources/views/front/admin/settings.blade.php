@extends('front.layouts.dashboard')

@section('title', 'الإعدادات')
@section('page-title', 'الإعدادات')
@section('page-description', 'تحديث بيانات الحساب والإعدادات العامة للنظام')

@section('page-actions')
<a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
    <i class="fas fa-arrow-right me-2"></i> العودة للوحة التحكم
</a>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-6">
        <div class="section-card p-4">
            <h5 class="mb-4">الإعدادات الشخصية</h5>
            <form method="POST" action="{{ route('admin.settings.update') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">الاسم الكامل</label>
                    <input type="text" name="name" class="form-control" value="{{ $user['first_name']. ' '. $user['fourth_name'] ?? '' }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">البريد الإلكتروني</label>
                    <input type="email" name="email" class="form-control" value="{{ $user['email'] ?? '' }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">رقم الهاتف</label>
                    <input type="tel" name="phone" class="form-control" value="{{ $user['phone'] ?? '' }}">
                </div>
                <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
            </form>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="section-card p-4">
            <h5 class="mb-4">الأمان وتغيير كلمة المرور</h5>
            <form method="POST" action="{{ route('admin.settings.update') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">كلمة المرور الحالية</label>
                    <input type="password" name="current_password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">كلمة المرور الجديدة</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">تأكيد كلمة المرور</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-warning">تحديث كلمة المرور</button>
            </form>
        </div>
    </div>
</div>
@endsection
