@extends('front.layouts.dashboard')

@section('title', 'إدارة المستفيدين')
@section('page-title', 'إدارة المستفيدين')
@section('page-description', 'تابع حالة المستفيدين وأضف سجلات جديدة بسهولة')

@section('page-actions')
<a href="{{ route('admin.benefictiary.create') }}" class="btn btn-outline-primary">
    <i class="fas fa-plus me-2"></i> إضافة مستفيد
</a>
@endsection

@section('content')
<div class="section-card p-4 mb-4">
    <form method="GET" action="{{ route('admin.benefictiary.index') }}" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label">البحث</label>
            <input type="text" name="search" class="form-control" placeholder="اسم المستفيد أو رقم الهوية أو البريد" value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">الحالة</label>
            <select name="status" class="form-select">
                <option value="">الحالة الكاملة</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>نشط</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>معلق</option>
                <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>مكتمل</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">تصفية</button>
        </div>
        <div class="col-md-2">
            <a href="{{ route('admin.benefictiary.index') }}" class="btn btn-outline-secondary w-100">مسح</a>
        </div>
    </form>
</div>

<div class="section-card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>الاسم</th>
                    <th>رقم الهوية</th>
                    <th>البريد</th>
                    <th>تاريخ الميلاد</th>
                    <th>الهاتف</th>
                    <th>أفراد العائلة</th>
                    <th>المنطقة</th>
                    <th>العنوان</th>
                    <th>الدور</th>
                    <th>الحالة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                {{-- loop over the whole beneficiraries then for  each one print his data from the data base --}}
                @forelse($beneficiaries as $beneficiary)
                    <tr>
                        <td>{{ trim($beneficiary->first_name.' '.($beneficiary->second_name ?? '').' '.($beneficiary->third_name ?? '').' '.($beneficiary->fourth_name ?? '')) }}</td>
                        <td>{{ $beneficiary->national_id }}</td>
                        <td>{{ $beneficiary->email }}</td>
                        <td>{{ $beneficiary->birth_date ?? '-' }}</td>
                        <td>{{ $beneficiary->phone }}</td>
                        <td>{{ $beneficiary->family_members }}</td>
                        <td>{{ $beneficiary->area }}</td>
                        <td>{{ $beneficiary->address }}</td>
                        <td>{{ $beneficiary->role }}</td>
                        <td><span class="status-pill {{ $beneficiary->status === 'active' ? 'success' : ($beneficiary->status === 'pending' ? 'warning' : 'secondary') }}">{{ $beneficiary->status }}</span></td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.benefictiary.show', $beneficiary->id) }}" class="btn btn-sm btn-outline-primary">عرض</a>
                                <a href="{{ route('admin.benefictiary.edit', $beneficiary->id) }}" class="btn btn-sm btn-outline-secondary">تعديل</a>
                                <form action="{{ route('admin.benefictiary.destroy', $beneficiary->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا المستخدم؟');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">حذف</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" class="text-center text-muted">لا يوجد مستخدمون</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $beneficiaries->links() }}
    </div>
</div>
@endsection
