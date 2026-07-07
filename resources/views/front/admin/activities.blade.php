@extends('front.layouts.dashboard')

@section('title', 'سجل الأنشطة')
@section('page-title', 'سجل الأنشطة')
@section('page-description', 'عرض جميع الأنشطة والتغييرات التي تم تسجيلها في النظام')

@section('content')
<div class="section-card p-4 mb-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>التاريخ</th>
                    <th>المستخدم</th>
                    <th>الحدث</th>
                    <th>التفاصيل</th>
                </tr>
            </thead>
            <tbody>
                @forelse($activities as $activity)
                    <tr>
                        <td>{{ $activity->created_at->format('Y-m-d H:i') }}</td>
                        <td>{{ $activity->user?->first_name ?? 'غير معروف' }}</td>
                        <td>{{ $activity->action }}</td>
                        <td>{{ $activity->details }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">لا توجد أنشطة حتى الآن.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">
        {{ $activities->links() }}
    </div>
</div>
@endsection
