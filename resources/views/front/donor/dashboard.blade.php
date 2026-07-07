@extends('front.layouts.dashboard')

@section('title', 'لوحة المتبرع')
@section('page-title', 'لوحة المتبرع')
@section('page-description', 'عرض سريع لحالة التبرع وجدول المساهمات')

@section('page-actions')
<a href="{{ route('donor.donations.create') }}" class="btn btn-success me-2">
    <i class="fas fa-plus me-2"></i> إضافة تبرع
</a>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="section-card p-4 h-100">
            <p class="text-muted small mb-2">إجمالي التبرعات</p>
            <h2 class="mb-1">{{ $totalDonations ?? 0 }}</h2>
            <span class="text-success">{{ $donationGrowth ?? '+15%' }}</span>
        </div>
    </div>
    <div class="col-md-4">
        <div class="section-card p-4 h-100">
            <p class="text-muted small mb-2">قيمتك المالية</p>
            @forelse($donationValuesByCurrency ?? [] as $currency => $total)
                <h3 class="mb-2">{{ number_format($total, 2) }} <span class="fs-6 text-muted">{{ $currency }}</span></h3>
            @empty
                <h3 class="mb-1">0</h3>
            @endforelse
        </div>
    </div>
    <div class="col-md-4">
        <div class="section-card p-4 h-100">
            <p class="text-muted small mb-2">آخر تبرع</p>
            <h2 class="mb-1">{{ $lastDonationDate ?? 'لم يحدث بعد' }}</h2>
        </div>
    </div>
</div>

<div class="section-card p-4 mt-4">
    <h5 class="mb-3">سجل التبرعات</h5>

    <form method="GET" action="{{ route('donor.dashboard') }}" class="row g-3 mb-4">
        <div class="col-md-3">
            <label for="date_from" class="form-label">من تاريخ</label>
            <input type="date" class="form-control" id="date_from" name="date_from" value="{{ request('date_from') }}">
        </div>
        <div class="col-md-3">
            <label for="date_to" class="form-label">إلى تاريخ</label>
            <input type="date" class="form-control" id="date_to" name="date_to" value="{{ request('date_to') }}">
        </div>
        <div class="col-md-3">
            <label for="status" class="form-label">الحالة</label>
            <select class="form-select" id="status" name="status">
                <option value="">الكل</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>مكتمل</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>قيد الانتظار</option>
            </select>
        </div>
        <div class="col-md-3 d-flex align-items-end gap-2">
            <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter me-2"></i> تصفية</button>
            <a href="{{ route('donor.dashboard') }}" class="btn btn-secondary w-100"><i class="fas fa-times me-2"></i> مسح</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>التاريخ</th>
                    <th>القيمة</th>
                    <th>العملة</th>
                    <th>طريقة الدفع</th>
                    <th>الحالة</th>
                </tr>
            </thead>
            <tbody>
                @forelse($donations as $donation)
                    <tr>
                        <td>{{ $donation->donated_at ? \Carbon\Carbon::parse($donation->donated_at)->format('Y-m-d') : \Carbon\Carbon::parse($donation->created_at)->format('Y-m-d') }}</td>
                        <td>{{ $donation->amount }}</td>
                        <td>{{ $donation->currency }}</td>
                        <td>{{ $donation->payment_method }}</td>
                        <td><span class="badge bg-success">{{ $donation->status == 'completed' ? 'مكتمل' : $donation->status }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">ليس هناك تبرعات حتى الآن</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="mt-4">
        {{ $donations->links() }}
    </div>
</div>
@endsection
