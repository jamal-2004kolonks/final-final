@extends('front.layouts.dashboard')

@section('title', 'إضافة مستفيد')
@section('page-title', 'إدارة المستفيدين')
@section('page-description', 'إضافة مستفيد')

@section('content')
<div class="section-card p-4 mb-4">
    <form method="post" action="{{ route('admin.benefictiary.store') }}" class="row g-3 align-items-end">
        @csrf

        <div class="col-md-3">
            <label class="form-label">الاسم الأول</label>
            <input type="text" name="f_name" class="form-control @error('f_name') is-invalid @enderror" placeholder="الاسم الأول للمستفيد" value="{{ old('f_name') }}" required>
            @error('f_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-3">
            <label class="form-label">الاسم الثاني</label>
            <input type="text" name="s_name" class="form-control @error('s_name') is-invalid @enderror" placeholder="الاسم الثاني للمستفيد" value="{{ old('s_name') }}" required>
            @error('s_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-3">
            <label class="form-label">الاسم الثالث</label>
            <input type="text" name="t_name" class="form-control @error('t_name') is-invalid @enderror" placeholder="الاسم الثالث للمستفيد" value="{{ old('t_name') }}" required>
            @error('t_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-3">
            <label class="form-label">الاسم الأخير</label>
            <input type="text" name="l_name" class="form-control @error('l_name') is-invalid @enderror" placeholder="الاسم الأخير للمستفيد" value="{{ old('l_name') }}" required>
            @error('l_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-3">
            <label class="form-label">رقم الهوية</label>
            <input type="number" name="national_id" class="form-control @error('national_id') is-invalid @enderror" placeholder="رقم الهوية" value="{{ old('national_id') }}" min="000000000" max="999999999" required>
            @error('national_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-3">
            <label class="form-label">البريد الإلكتروني</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="البريد الإلكتروني" value="{{ old('email') }}" required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-3">
            <label class="form-label">تاريخ الميلاد</label>
            <input type="date" name="date_of_birth" class="form-control @error('date_of_birth') is-invalid @enderror" placeholder="تاريخ الميلاد" value="{{ old('date_of_birth') }}" required>
            @error('date_of_birth')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-3">
            <label class="form-label">رقم الجوال</label>
            <input type="number" name="phone" class="form-control @error('phone') is-invalid @enderror" placeholder="رقم الجوال" value="{{ old('phone') }}" required>
            @error('phone')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">عدد أفراد العائلة</label>
            <input type="number" name="num_family" class="form-control @error('num_family') is-invalid @enderror" placeholder="عدد أفراد العائلة" value="{{ old('num_family') }}" required>
            @error('num_family')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">المنطقة</label>
            <input type="text" name="area" class="form-control @error('area') is-invalid @enderror" placeholder="المنطقة" value="{{ old('area') }}" required>
            @error('area')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">العنوان بالتفصيل</label>
            <input type="text" name="address" class="form-control @error('address') is-invalid @enderror" placeholder="العنوان بالتفصيل" value="{{ old('address') }}" required>
            @error('address')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">كلمة المرور</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="كلمة المرور" required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">تأكيد كلمة المرور</label>
            <input type="password" name="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror" placeholder="تأكيد كلمة المرور" required>
            @error('password_confirmation')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-primary w-100">إضافة</button>
        </div>
    </form>
</div>

@endsection
