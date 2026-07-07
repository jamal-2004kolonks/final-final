@extends('front.layouts.dashboard')

@section('title', 'تحديث البيانات الشخصية')
@section('page-title', 'تحديث البيانات الشخصية')
@section('page-description', 'تحديث معلومات التواصل والبيانات الأساسية')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="section-card p-4">
            <form action="{{ route('user.profile.update') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="phone" class="form-label">رقم الهاتف</label>
                    <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" required>
                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="family_members" class="form-label">عدد أفراد الأسرة</label>
                    <input type="number" class="form-control @error('family_members') is-invalid @enderror" id="family_members" name="family_members" value="{{ old('family_members', $user->family_members) }}" required>
                    @error('family_members') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="area" class="form-label">المنطقة</label>
                    <input type="text" class="form-control @error('area') is-invalid @enderror" id="area" name="area" value="{{ old('area', $user->area) }}" required>
                    @error('area') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label">العنوان بالتفصيل</label>
                    <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="3" required>{{ old('address', $user->address) }}</textarea>
                    @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('user.dashboard') }}" class="btn btn-secondary">إلغاء</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> حفظ التعديلات
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
