@extends('front.layouts.dashboard')

@section('title', 'التقارير')
@section('page-title', 'التقارير والإحصاءات')
@section('page-description', 'عرض بيانات التوزيع والمساعدات بصورة واضحة')

@section('page-actions')
<a href="{{ route('admin.reports.index', array_merge(request()->query(), ['export' => 1])) }}" class="btn btn-success">
    <i class="fas fa-file-export me-2"></i> تصدير التقرير
</a>
@endsection

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="section-card p-4 h-100 text-center">
            <h6 class="text-muted">إجمالي المستفيدين</h6>
            <h2>{{ $reportStats['beneficiaries'] ?? 0 }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="section-card p-4 h-100 text-center">
            <h6 class="text-muted">إجمالي المساعدات</h6>
            <h2>{{ $reportStats['aid_count'] ?? 0 }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="section-card p-4 h-100 text-center">
            <h6 class="text-muted">القيمة الإجمالية</h6>
            <h2>{{ $reportStats['total_value'] ?? 0 }} شيكل</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="section-card p-4 h-100 text-center">
            <h6 class="text-muted">متوسط يومي</h6>
            <h2>{{ $reportStats['daily_average'] ?? 0 }}</h2>
        </div>
    </div>
</div>

<div class="section-card p-4 mb-4">
    <form method="GET" action="{{ route('admin.reports.index') }}" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label">من</label>
            <input type="date" name="from" class="form-control" value="{{ request('from') }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">إلى</label>
            <input type="date" name="to" class="form-control" value="{{ request('to') }}">
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-primary w-100">عرض التقرير</button>
        </div>
    </form>
</div>

<div class="section-card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>التاريخ</th>
                    <th>المستفيد</th>
                    <th>نوع المساعدة</th>
                    <th>القيمة</th>
                    <th>المنطقة</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reportRows ?? [] as $row)
                    <tr>
                        <td>{{ $row['date'] }}</td>
                        <td>{{ $row['beneficiary'] }}</td>
                        <td>{{ $row['type'] }}</td>
                        <td>{{ $row['amount'] }}</td>
                        <td>{{ $row['location'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">لا توجد بيانات في الفترة المحددة</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
