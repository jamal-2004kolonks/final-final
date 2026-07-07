<div class="sidebar-brand text-center p-4 border-bottom">
    <i class="fas fa-hand-holding-heart fa-2x text-white"></i>
    <h5 class="text-white mt-3 mb-1">GADIS</h5>
    <p class="text-white-50 small mb-0">نظام إدارة المساعدات</p>
</div>
<nav class="nav flex-column p-3">
    @php
        $dashboardRoute = 'home';
        if (auth()->check()) {
            $role = auth()->user()->role;
            if ($role === 'admin') {
                $dashboardRoute = 'admin.dashboard';
            } elseif ($role === 'donor') {
                $dashboardRoute = 'donor.dashboard';
            } else {
                $dashboardRoute = 'user.dashboard';
            }
        }
    @endphp
    
    <a class="nav-link @if(request()->routeIs($dashboardRoute)) active @endif" href="{{ route($dashboardRoute) }}">
        <i class="fas fa-tachometer-alt me-2"></i> لوحة التحكم
    </a>
    
    @if(auth()->check() && auth()->user()->role === 'admin')
        <a class="nav-link @if(request()->routeIs('admin.aid-requests.index')) active @endif" href="{{ route('admin.aid-requests.index') }}">
            <i class="fas fa-hand-holding-heart me-2"></i> طلبات المساعدة
        </a>
        <a class="nav-link @if(request()->routeIs('admin.benefictiary.index')) active @endif" href="{{ route('admin.benefictiary.index') }}">
            <i class="fas fa-users me-2"></i> إدارة المستفيدين
        </a>
        <a class="nav-link @if(request()->routeIs('admin.aid-registration')) active @endif" href="{{ route('admin.aid-record.index') }}">
            <i class="fas fa-boxes me-2"></i> تسجيل المساعدات
        </a>
        <a class="nav-link @if(request()->routeIs('admin.reports.index')) active @endif" href="{{ route('admin.reports.index') }}">
            <i class="fas fa-chart-line me-2"></i> التقارير
        </a>
        <a class="nav-link @if(request()->routeIs('admin.notifications.index')) active @endif" href="{{ route('admin.notifications.index') }}">
            <i class="fas fa-bell me-2"></i> الإشعارات
        </a>
        <a class="nav-link @if(request()->routeIs('admin.settings.index')) active @endif" href="{{ route('admin.settings.index') }}">
            <i class="fas fa-cog me-2"></i> الإعدادات
        </a>
    @endif

    <a class="nav-link text-danger mt-4" href="{{ route('logout') }}">
        <i class="fas fa-sign-out-alt me-2"></i> تسجيل الخروج
    </a>
</nav>
