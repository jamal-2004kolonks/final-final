@extends('front.layouts.dashboard')

@section('title', 'تسجيل المساعدات')
@section('page-title', 'تسجيل المساعدات')
@section('page-description', 'سجل المساعدات بطريقة منظمة لتسهيل المتابعة')

@section('page-actions')
<a href="{{ route('admin.aid-record.create') }}" class="btn btn-outline-secondary">
    <i class="fas fa-user-plus me-2"></i> إضافة مساعدة جديدة
</a>
@endsection

@section('content')
<div class="section-card p-4 mb-4">
    <h5 class="mb-3">بحث عن المستفيد أو السجل</h5>
    <form method="GET" action="{{ route('admin.aid-record.index') }}" class="row g-3 align-items-end">
        <div class="col-md-5">
            <label class="form-label">الاسم أو رقم الهوية</label>
            <input type="text" name="query" class="form-control" placeholder="ابحث هنا" value="{{ request('query') }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">نوع المساعدة</label>
            <select name="aid_type" class="form-select">
                <option value="">كل الأنواع</option>
                @foreach($aidTypes as $type)
                    <option value="{{ $type->id }}" @selected(request('aid_type') == $type->id)>{{ $type->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">بحث</button>
                <a href="{{ route('admin.aid-record.index') }}" class="btn btn-outline-secondary">مسح</a>
            </div>
        </div>
    </form>
</div>

<div class="row g-4">
    <div class="col-lg-12">
        <div class="section-card p-4">
            <h5 class="mb-3">سجل المساعدات</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>المستفيد</th>
                            <th>الهوية</th>
                            <th>نوع المساعدة</th>
                            <th>الكمية</th>
                            <th>الموقع</th>
                            <th>ملاحظات</th>
                            <th>الإيصال</th>
                            <th>مسجل بواسطة</th>
                            <th>تاريخ التسجيل</th>
                            <th>تاريخ التسليم</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($aidRecords as $item)
                            <tr>
                                <td>
                                    {{ trim(optional($item->beneficiary)->first_name . ' ' . optional($item->beneficiary)->second_name . ' ' . optional($item->beneficiary)->third_name . ' ' . optional($item->beneficiary)->fourth_name) ?: '-' }}
                                </td>
                                <td>{{ optional($item->beneficiary)->national_id ?? '-' }}</td>
                                <td>{{ optional($item->aidType)->name ?? '-' }}</td>
                                <td>{{ $item->quantity ? $item->quantity . ' ' . optional($item->aidType)->unit : '-' }}</td>
                                <td>{{ $item->location ?? '-' }}</td>
                                <td>{{ $item->notes ?? '-' }}</td>
                                <td>{{ $item->receipt_generated ? 'نعم' : 'لا' }}</td>
                                <td>{{ trim(optional($item->user)->first_name . ' ' . optional($item->user)->second_name . ' ' . optional($item->user)->third_name . ' ' . optional($item->user)->fourth_name) ?: '-' }}</td>
                                <td>{{ optional($item->created_at)->format('Y-m-d') ?? '-' }}</td>
                                <td>{{ $item->date ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted">لا توجد سجلات حتى الآن</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">إجمالي السجلات: {{ $aidRecords->total() }}</div>
                <div>{{ $aidRecords->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
