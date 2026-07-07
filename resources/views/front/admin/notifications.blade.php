@extends('front.layouts.dashboard')

@section('title', 'الإشعارات')
@section('page-title', 'الإشعارات')
@section('page-description', 'تابع كل الإشعارات والتنبيهات الخاصة بالنظام')

@section('page-actions')
<form method="POST" action="{{ route('admin.notifications.markAllRead') }}" class="d-inline">
    @csrf
    <button type="submit" class="btn btn-outline-secondary">
        <i class="fas fa-check-double me-2"></i> قراءة الكل
    </button>
</form>
@endsection

@section('content')
<div class="section-card p-4">
    @if(!empty($notifications))
        <div class="list-group">
            @foreach($notifications as $notification)
                <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="mb-1">{{ $notification['title'] }}</h6>
                        <p class="mb-1 text-muted">{{ $notification['message'] }}</p>
                        <small class="text-secondary">{{ $notification['time'] }}</small>
                    </div>
                    <span class="status-pill {{ $notification['status_class'] ?? 'success' }}">{{ $notification['status'] }}</span>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-5 text-muted">
            <i class="fas fa-bell-slash fa-2x mb-3"></i>
            <p class="mb-0">لا توجد إشعارات جديدة.</p>
        </div>
    @endif
</div>
@endsection
