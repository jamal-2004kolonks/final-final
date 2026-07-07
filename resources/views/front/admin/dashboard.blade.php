@extends('front.layouts.dashboard')

@section('title', 'لوحة تحكم الإدارة')
@section('page-title', 'لوحة التحكم')
@section('page-description', 'ملخص حالة النظام في لمحة سريعة')

@section('page-actions')
<a href="{{ route('admin.settings.index') }}" class="btn btn-outline-secondary me-2">
    <i class="fas fa-cog me-2"></i> إعدادات النظام
</a>
<a href="{{ route('admin.activities.index') }}" class="btn btn-secondary">
    <i class="fas fa-list me-2"></i> عرض الأنشطة
</a>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-md-3">
        <div class="section-card p-4 h-100">
            <p class="text-muted small mb-2">إجمالي المستفيدين</p>
            <h2 class="mb-1">{{ $users->count() ?? 0 }}</h2>
            {{-- <span class="text-success">{{ $beneficiariesGrowth ?? '12%' }}</span> --}}
        </div>
    </div>
    <div class="col-md-3">
        <div class="section-card p-4 h-100">
            <p class="text-muted small mb-2">إجمالي الطلبات</p>
            <h2 class="mb-1">{{ $totalRequests ?? 0 }}</h2>
            {{-- <span class="text-warning">{{ $requestsGrowth ?? '8%' }}</span> --}}
        </div>
    </div>
    <div class="col-md-3">
        <div class="section-card p-4 h-100">
            <p class="text-muted small mb-2">المساعدات الموزعة</p>
            <h2 class="mb-1">{{ $totalAid ?? 0 }}</h2>
            {{-- <span class="text-success">{{ $aidGrowth ?? '18%' }}</span> --}}
        </div>
    </div>
    <div class="col-md-3">
        <div class="section-card p-4 h-100">
            <p class="text-muted small mb-2">المساعدات المتبقية</p>
            <h2 class="mb-1">{{ $remainingAid ?? 0 }}</h2>
            {{-- <span class="text-danger">{{ $remainingGrowth ?? '-3%' }}</span> --}}
        </div>
    </div>
</div>

<div class="row g-4 mt-3">
    <div class="col-lg-6">
        <div class="section-card p-4">
            <h5 class="mb-3">النشاط الأخير</h5>
            <ul class="list-group list-group-flush">
                @foreach($recentActions ?? [] as $action)
                    <li class="list-group-item d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1">{{ $action['title'] }}</p>
                            <small class="text-muted">{{ $action['time'] }}</small>
                        </div>
                        <span class="status-pill {{ $action['status_class'] ?? 'success' }}">{{ $action['status'] }}</span>
                    </li>
                @endforeach
                @if(empty($recentActions))
                    <li class="list-group-item text-center text-muted">لا توجد عمليات حديثة</li>
                @endif
            </ul>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="section-card p-4">
            <h5 class="mb-3">ملخص المساعدات</h5>
            <dl class="row">
                <dt class="col-6 text-muted">الطلبات الجديدة</dt>
                <dd class="col-6">{{ $newRequests ?? 0 }}</dd>
                <dt class="col-6 text-muted">المستفيدين النشطين</dt>
                <dd class="col-6">{{ $activeBeneficiaries ?? 0 }}</dd>
                <dt class="col-6 text-muted">المساعدات المالية</dt>
                <dd class="col-6">{{ $monetaryAid ?? 0 }} شيكل</dd>
                <dt class="col-6 text-muted">المساعدات العينية</dt>
                <dd class="col-6">{{ $inKindAid ?? 0 }}</dd>
            </dl>
        </div>
    </div>
</div>
@endsection
