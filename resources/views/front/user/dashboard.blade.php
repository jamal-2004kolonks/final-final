@extends('front.layouts.dashboard')

@section('title', 'لوحة المستفيد')
@section('page-title', 'مرحباً، ' . ($user->first_name ?? $user->email))
@section('page-description', 'عرض المساعدات المستلمة وحالة الطلبات')

@section('page-actions')
<a href="{{ route('user.profile.edit') }}" class="btn btn-outline-secondary me-2">
    <i class="fas fa-user-edit me-2"></i> تحديث البيانات
</a>
<a href="{{ route('user.requests.create') }}" class="btn btn-primary">
    <i class="fas fa-plus me-2"></i> تقديم طلب مساعدة
</a>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-md-12">
        <div class="section-card p-4">
            <h5 class="mb-3">طلبات المساعدة الحالية</h5>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>رقم الطلب</th>
                            <th>نوع المساعدة</th>
                            <th>تاريخ الطلب</th>
                            <th>الحالة</th>
                            <th>ملاحظات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($aidRequests as $req)
                            <tr>
                                <td>#{{ $req->id }}</td>
                                <td>{{ $req->aidType->name ?? 'غير محدد' }}</td>
                                <td>{{ $req->created_at->format('Y-m-d') }}</td>
                                <td>
                                    <span class="badge bg-{{ $req->status == 'approved' ? 'success' : ($req->status == 'rejected' ? 'danger' : 'warning') }}">
                                        {{ $req->status == 'approved' ? 'مقبول' : ($req->status == 'rejected' ? 'مرفوض' : 'قيد الانتظار') }}
                                    </span>
                                </td>
                                <td>{{ Str::limit($req->notes, 30) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">لا توجد طلبات مساعدة حالية.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <div class="section-card p-4">
            <h5 class="mb-3">سجل المساعدات المستلمة</h5>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>التاريخ</th>
                            <th>نوع المساعدة</th>
                            <th>الكمية</th>
                            <th>الموقع</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($aidRecords as $record)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($record->date)->format('Y-m-d') }}</td>
                                <td>{{ $record->aidType->name ?? 'غير محدد' }}</td>
                                <td>{{ $record->quantity ?? '-' }} {{ $record->aidType->unit ?? '' }}</td>
                                <td>{{ $record->location ?? 'غير محدد' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">لم يتم استلام أي مساعدات حتى الآن.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
