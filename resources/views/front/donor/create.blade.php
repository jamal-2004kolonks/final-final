@extends('front.layouts.dashboard')

@section('title', 'إضافة تبرع جديد')
@section('page-title', 'إضافة تبرع جديد')
@section('page-description', 'أدخل بيانات التبرع الجديد ليتم إضافته إلى سجلك.')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="section-card p-4">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('donor.donations.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="amount" class="form-label">قيمة التبرع</label>
                    <input type="number" step="0.01" class="form-control @error('amount') is-invalid @enderror" id="amount" name="amount" value="{{ old('amount') }}" required placeholder="أدخل القيمة">
                    @error('amount')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="currency" class="form-label">العملة</label>
                    <select class="form-select @error('currency') is-invalid @enderror" id="currency" name="currency" required>
                        <option value="ILS" {{ old('currency') == 'ILS' ? 'selected' : '' }}>شيكل (ILS)</option>
                        <option value="USD" {{ old('currency') == 'USD' ? 'selected' : '' }}>دولار أمريكي (USD)</option>
                        <option value="JOD" {{ old('currency') == 'JOD' ? 'selected' : '' }}>دينار أردني (JOD)</option>
                        <option value="EUR" {{ old('currency') == 'EUR' ? 'selected' : '' }}>يورو (EUR)</option>
                    </select>
                    @error('currency')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="payment_method" class="form-label">طريقة الدفع</label>
                    <select class="form-select @error('payment_method') is-invalid @enderror" id="payment_method" name="payment_method" required>
                        <option value="" disabled selected>اختر طريقة الدفع...</option>
                        <option value="Bank Transfer" {{ old('payment_method') == 'Bank Transfer' ? 'selected' : '' }}>تحويل بنكي</option>
                        <option value="Credit Card" {{ old('payment_method') == 'Credit Card' ? 'selected' : '' }}>بطاقة ائتمانية</option>
                        <option value="PayPal" {{ old('payment_method') == 'PayPal' ? 'selected' : '' }}>باي بال (PayPal)</option>
                        <option value="Cash" {{ old('payment_method') == 'Cash' ? 'selected' : '' }}>نقدي</option>
                    </select>
                    @error('payment_method')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('donor.dashboard') }}" class="btn btn-secondary">إلغاء</a>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-1"></i> حفظ التبرع
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
