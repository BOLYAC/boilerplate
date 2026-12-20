<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index3.html" class="brand-link">
        <img src="{{ asset('backend/img/logo.png') }}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3"
             style="opacity: .8">
        <span class="brand-text font-weight-light">{{ __('App Name') }}</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{ asset('backend/img/avatar.png') }}" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block">User Name</a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class
										 with font-awesome or any other icon font library -->
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link active">
                        <i class="nav-icon fas fa-tachometer-alt text-blue"></i>{{ __('Dashboard') }}
                    </a>
                </li>
                @can('manage contacts')
                    <li class="nav-item">
                        <a href="{{ route('admin.contacts.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-address-book text-cyan"></i>
                            <p>{{ __('Contacts') }}</p>
                        </a>
                    </li>
                @endcan
                @can('manage leads')
                    <li class="nav-item">
                        <a href="{{ route('admin.leads.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-filter text-cyan"></i>
                            <p>{{ __('Leads') }}</p>
                        </a>
                    </li>
                @endcan
                @can('manage clients')
                    <li class="nav-item">
                        <a href="{{ route('admin.clients.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-user-check text-cyan"></i>
                            <p>{{ __('Clients') }}</p>
                        </a>
                    </li>
                @endcan
                @can('manage meta connections')
                    <li class="nav-item">
                        <a href="{{ route('admin.meta-connections.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-plug text-cyan"></i>
                            <p>{{ __('Meta Connections') }}</p>
                        </a>
                    </li>
                @endcan
                @can('manage whatsapp')
                    <li class="nav-item">
                        <a href="{{ route('admin.whatsapp.index') }}" class="nav-link">
                            <i class="nav-icon fab fa-whatsapp text-cyan"></i>
                            <p>{{ __('WhatsApp') }}</p>
                        </a>
                    </li>
                @endcan
                @can('view failed jobs')
                    <li class="nav-item">
                        <a href="{{ route('admin.failed-jobs.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-exclamation-triangle text-cyan"></i>
                            <p>{{ __('Failed Jobs') }}</p>
                        </a>
                    </li>
                @endcan
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
