<div class="customer-sidebar">
    <div class="sidebar-header">
        <h4 class="mb-0">{{ __('My Account') }}</h4>
    </div>
    <nav class="sidebar-nav">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="{{ route('customer_dashboard') }}" class="nav-link {{ request()->routeIs('customer_dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt me-2"></i>{{ DASHBOARD }}
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('customer_listing_view') }}" class="nav-link {{ request()->routeIs('customer_listing_view') ? 'active' : '' }}">
                    <i class="fas fa-list me-2"></i>{{ ALL_LISTINGS }}
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('customer_listing_add') }}" class="nav-link {{ request()->routeIs('customer_listing_add') ? 'active' : '' }}">
                    <i class="fas fa-plus-circle me-2"></i>{{ ADD_LISTING }}
                </a>
            </li>
            <li class="nav-divider"></li>
            <li class="nav-item">
                <a href="{{ route('customer_update_profile') }}" class="nav-link {{ request()->routeIs('customer_update_profile') ? 'active' : '' }}">
                    <i class="fas fa-user-edit me-2"></i>{{ EDIT_PROFILE }}
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('customer_update_password') }}" class="nav-link {{ request()->routeIs('customer_update_password') ? 'active' : '' }}">
                    <i class="fas fa-key me-2"></i>{{ EDIT_PASSWORD }}
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('customer_update_photo') }}" class="nav-link {{ request()->routeIs('customer_update_photo') ? 'active' : '' }}">
                    <i class="fas fa-camera me-2"></i>{{ EDIT_PHOTO }}
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('customer_update_banner') }}" class="nav-link {{ request()->routeIs('customer_update_banner') ? 'active' : '' }}">
                    <i class="fas fa-image me-2"></i>{{ EDIT_BANNER }}
                </a>
            </li>
            <li class="nav-divider"></li>
            <li class="nav-item">
                <a href="{{ route('customer_logout') }}" class="nav-link text-danger">
                    <i class="fas fa-sign-out-alt me-2"></i>{{ LOGOUT }}
                </a>
            </li>
        </ul>
    </nav>
</div>

<style>
.customer-sidebar {
    background: #ffffff;
    border-radius: 8px;
    box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
    overflow: hidden;
    margin-bottom: 30px;
}

.sidebar-header {
    background: #4a6cf7;
    color: white;
    padding: 20px;
}

.sidebar-header h4 {
    font-weight: 600;
    font-size: 1.25rem;
    margin: 0;
}

.sidebar-nav {
    padding: 15px 0;
}

.nav-link {
    color: #4a5568;
    padding: 12px 20px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    border-left: 3px solid transparent;
}

.nav-link:hover {
    background-color: #f8f9fa;
    color: #4a6cf7;
    padding-left: 25px;
}

.nav-link.active {
    background-color: #f0f4ff;
    color: #4a6cf7;
    border-left-color: #4a6cf7;
    font-weight: 500;
}

.nav-link i {
    width: 20px;
    text-align: center;
    margin-right: 10px;
}

.nav-divider {
    height: 1px;
    background-color: #edf2f7;
    margin: 10px 0;
}

.nav-link.text-danger {
    color: #e53e3e !important;
}

.nav-link.text-danger:hover {
    background-color: #fff5f5;
    color: #c53030 !important;
}

@media (max-width: 991.98px) {
    .customer-sidebar {
        margin-bottom: 20px;
    }
}
</style>
