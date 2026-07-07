@extends('front.layouts.dashboard')

@section('title', 'طلبات المساعدة')
@section('page-title', 'إدارة طلبات المساعدة')
@section('page-description', 'مراجعة طلبات المساعدة المقدمة من المستفيدين')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white p-4 d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-hand-holding-heart me-2 text-primary"></i> قائمة طلبات المساعدة</h5>
        
        <form action="{{ route('admin.aid-requests.index') }}" method="GET" class="d-flex gap-2">
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="" {{ request('status') == '' ? 'selected' : '' }}>جميع الحالات</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>قيد الانتظار</option>
                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>مقبول</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>مرفوض</option>
            </select>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4">رقم الطلب</th>
                        <th>اسم المستفيد</th>
                        <th>نوع المساعدة</th>
                        <th>التاريخ</th>
                        <th>الحالة</th>
                        <th>الملاحظات</th>
                        <th class="text-center">إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($aidRequests as $request)
                        <tr>
                            <td class="px-4">#{{ $request->id }}</td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="fw-bold">{{ $request->user->first_name ?? '' }} {{ $request->user->second_name ?? '' }} {{ $request->user->fourth_name ?? '' }}</span>
                                    <span class="text-muted small">{{ $request->user->national_id ?? 'لا يوجد رقم هوية' }}</span>
                                </div>
                            </td>
                            <td>{{ $request->aidType->name ?? 'غير محدد' }}</td>
                            <td>{{ $request->created_at->format('Y-m-d') }}</td>
                            <td>
                                @if($request->status == 'pending')
                                    <span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i> قيد الانتظار</span>
                                @elseif($request->status == 'approved')
                                    <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i> مقبول</span>
                                @else
                                    <span class="badge bg-danger"><i class="fas fa-times-circle me-1"></i> مرفوض</span>
                                @endif
                            </td>
                            <td>
                                @if($request->notes)
                                    <button type="button" class="btn btn-sm btn-link text-decoration-none p-0" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $request->notes }}">
                                        <i class="fas fa-comment-alt text-secondary"></i> عرض الملاحظة
                                    </button>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($request->status == 'pending')
                                    <div class="d-flex justify-content-center gap-2">
                                        <form action="{{ route('admin.aid-requests.update-status', $request->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من قبول الطلب؟ سيتم تلقائياً إنشاء سجل مساعدة للمستفيد.')">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="btn btn-sm btn-success" data-bs-toggle="tooltip" title="قبول وإنشاء سجل المساعدة">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.aid-requests.update-status', $request->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من رفض الطلب؟')">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" data-bs-toggle="tooltip" title="رفض الطلب">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-muted small">تم الإجراء</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fas fa-inbox fa-3x mb-3 text-light"></i>
                                <h5>لا توجد طلبات مساعدة حالياً</h5>
                                <p>بمجرد قيام المستفيدين بتقديم طلبات جديدة، ستظهر هنا.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($aidRequests->hasPages())
        <div class="card-footer bg-white p-4">
            {{ $aidRequests->links() }}
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl)
    })
</script>
@endpush
