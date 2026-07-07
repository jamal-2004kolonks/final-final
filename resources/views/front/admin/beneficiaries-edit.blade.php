@extends('front.layouts.dashboard')

@section('title', 'تعديل المستفيد')
@section('page-title', 'تعديل المستفيد')
@section('page-description', 'قم بتحديث بيانات المستخدم وحفظ التغييرات')

@section('page-actions')
<a href="{{ route('admin.benefictiary.index') }}" class="btn btn-outline-secondary">
    <i class="fas fa-arrow-left me-2"></i> العودة إلى القائمة
</a>
@endsection

@section('content')
<div class="section-card p-4 mb-4">
    <form method="POST" action="{{ route('admin.benefictiary.update', $beneficiary->id) }}" class="row g-3 align-items-end">
        @csrf
        @method('PUT')

        <div class="col-md-3">
            <label class="form-label">الاسم الأول</label>
            <input type="text" name="f_name" class="form-control" value="{{ old('f_name', $beneficiary->first_name) }}" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">الاسم الثاني</label>
            <input type="text" name="s_name" class="form-control" value="{{ old('s_name', $beneficiary->second_name) }}" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">الاسم الثالث</label>
            <input type="text" name="t_name" class="form-control" value="{{ old('t_name', $beneficiary->third_name) }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">الاسم الأخير</label>
            <input type="text" name="l_name" class="form-control" value="{{ old('l_name', $beneficiary->fourth_name) }}">
        </div>

        <div class="col-md-3">
            <label class="form-label">رقم الهوية</label>
            <input type="text" name="national_id" class="form-control" value="{{ old('national_id', $beneficiary->national_id) }}" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">البريد الإلكتروني</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $beneficiary->email) }}" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">تاريخ الميلاد</label>
            <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth', $beneficiary->birth_date) }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">رقم الجوال</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone', $beneficiary->phone) }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">عدد أفراد العائلة</label>
            <input type="number" name="num_family" class="form-control" value="{{ old('num_family', $beneficiary->family_members) }}" min="0">
        </div>
        <div class="col-md-4">
            <label class="form-label">المنطقة</label>
            <input type="text" name="area" class="form-control" value="{{ old('area', $beneficiary->area) }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">العنوان بالتفصيل</label>
            <input type="text" name="address" class="form-control" value="{{ old('address', $beneficiary->address) }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">كلمة المرور الجديدة</label>
            <input type="password" name="password" class="form-control" placeholder="اتركه فارغاً إذا لم تتغير كلمة المرور">
        </div>
        <div class="col-md-4">
            <label class="form-label">تأكيد كلمة المرور</label>
            <input type="password" name="password_confirmation" class="form-control" placeholder="تأكيد كلمة المرور الجديدة">
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-primary w-100">حفظ التغييرات</button>
        </div>
    </form>
</div>
@endsection
