@extends('front.layouts.dashboard')

@section('title', 'عرض المستفيد')
@section('page-title', 'عرض المستفيد')
@section('page-description', 'تفاصيل المستخدم وقم بمراجعة بياناته')

@section('page-actions')
<a href="{{ route('admin.benefictiary.index') }}" class="btn btn-outline-secondary">
    <i class="fas fa-arrow-left me-2"></i> العودة إلى القائمة
</a>
@if($beneficiary)
<a href="{{ route('admin.benefictiary.edit', $beneficiary->id) }}" class="btn btn-outline-primary">
    <i class="fas fa-edit me-2"></i> تعديل
</a>
@endif
@endsection

@section('content')
<div class="section-card p-4">
    <div class="row gy-3">
        <div class="col-md-6">
            <strong>الاسم الكامل</strong>
            <p>{{ trim($beneficiary->first_name.' '.($beneficiary->second_name ?? '').' '.($beneficiary->third_name ?? '').' '.($beneficiary->fourth_name ?? '')) }}</p>
        </div>
        <div class="col-md-6">
            <strong>رقم الهوية</strong>
            <p>{{ $beneficiary->national_id }}</p>
        </div>
        <div class="col-md-6">
            <strong>البريد الإلكتروني</strong>
            <p>{{ $beneficiary->email }}</p>
        </div>
        <div class="col-md-6">
            <strong>تاريخ الميلاد</strong>
            <p>{{ $beneficiary->birth_date ?? '-' }}</p>
        </div>
        <div class="col-md-6">
            <strong>الهاتف</strong>
            <p>{{ $beneficiary->phone }}</p>
        </div>
        <div class="col-md-6">
            <strong>عدد أفراد العائلة</strong>
            <p>{{ $beneficiary->family_members }}</p>
        </div>
        <div class="col-md-6">
            <strong>المنطقة</strong>
            <p>{{ $beneficiary->area }}</p>
        </div>
        <div class="col-md-6">
            <strong>العنوان</strong>
            <p>{{ $beneficiary->address }}</p>
        </div>
        <div class="col-md-6">
            <strong>الدور</strong>
            <p>{{ $beneficiary->role }}</p>
        </div>
        <div class="col-md-6">
            <strong>الحالة</strong>
            <p>{{ $beneficiary->status }}</p>
        </div>
    </div>
</div>
@endsection
