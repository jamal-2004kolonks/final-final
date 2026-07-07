@extends('front.layouts.dashboard')

@section('title', 'تسجيل المساعدات')
@section('page-title', 'تسجيل المساعدات')
@section('page-description', 'سجل المساعدات بطريقة منظمة لتسهيل المتابعة')

@section('page-actions')
<a href="{{ route('admin.aid-record.index') }}" class="btn btn-outline-secondary">
   رجوع
</a>
@endsection

@section('content')


<div class="row g-6">
    <div class="col-lg-6">
        <div class="section-card p-4">
            <h5 class="mb-3">تفاصيل تسجيل المساعدة</h5>
            <form method="POST" action="{{ route('admin.aid-record.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">المستفيد</label>
                    <select name="beneficiary_id" class="form-select @error('beneficiary_id') is-invalid @enderror" required>
                        <option value="">اختر المستفيد</option>
                        @foreach($beneficiaries ?? [] as $beneficiary)
                            <option value="{{ $beneficiary->id }}" @selected(old('beneficiary_id') == $beneficiary->id)>
                                {{ trim($beneficiary->first_name . ' ' . $beneficiary->second_name . ' ' . $beneficiary->third_name . ' ' . $beneficiary->fourth_name) }} — {{ $beneficiary->national_id }}
                            </option>
                        @endforeach
                    </select>
                    @error('beneficiary_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">نوع المساعدة</label>
                    <select name="aid_type" class="form-select @error('aid_type') is-invalid @enderror" required>
                        <option value="">اختر النوع</option>
                        @foreach($aidTypes ?? [] as $type)
                            <option value="{{ $type->id }}" @selected(old('aid_type') == $type->id)>{{ $type->name }}</option>
                        @endforeach
                    </select>
                    @error('aid_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">الكمية أو القيمة</label>
                    <input type="number" name="amount" class="form-control @error('amount') is-invalid @enderror" placeholder="مثال: 5 أو 250" value="{{ old('amount') }}" step="0.01" min="0" required>
                    @error('amount')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">تاريخ التسليم</label>
                    <input type="date" name="delivery_date" class="form-control @error('delivery_date') is-invalid @enderror" value="{{ old('delivery_date') }}" required>
                    @error('delivery_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">موقع التسليم</label>
                    <input type="text" name="location" class="form-control @error('location') is-invalid @enderror" placeholder="أدخل موقع التسليم" value="{{ old('location') }}">
                    @error('location')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">ملاحظات</label>
                    <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" rows="3" placeholder="اكتب ملاحظات إضافية">{{ old('notes') }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-success">حفظ تسجيل المساعدة</button>
            </form>
        </div>
    </div>
</div>
@endsection
