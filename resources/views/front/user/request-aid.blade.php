@extends('front.layouts.dashboard')

@section('title', 'تقديم طلب مساعدة')
@section('page-title', 'تقديم طلب مساعدة')
@section('page-description', 'أدخل تفاصيل المساعدة التي تحتاجها')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="section-card p-4">
            <form action="{{ route('user.requests.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="aid_type_id" class="form-label">نوع المساعدة المطلوبة</label>
                    <select class="form-select @error('aid_type_id') is-invalid @enderror" id="aid_type_id" name="aid_type_id" required>
                        <option value="" disabled selected>اختر نوع المساعدة...</option>
                        @foreach($aidTypes as $type)
                            <option value="{{ $type->id }}" {{ old('aid_type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                        @endforeach
                    </select>
                    @error('aid_type_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="notes" class="form-label">ملاحظات إضافية (اختياري)</label>
                    <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="4" placeholder="اذكر أي تفاصيل قد تساعدنا في دراسة طلبك...">{{ old('notes') }}</textarea>
                    @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('user.dashboard') }}" class="btn btn-secondary">إلغاء</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane me-1"></i> إرسال الطلب
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
