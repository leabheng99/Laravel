<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="Laravel Blog Admin Dashboard — Manage products, categories, and analytics." />
    <title>@yield('page_title', 'Dashboard') — AdminLTE</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- AdminLTE v3 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">

    <style>
        /* ═══════════════════════════════════════════════
           CUSTOM DELETE MODAL
           ═══════════════════════════════════════════════ */
        .confirm-modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.5);
            backdrop-filter: blur(4px);
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            visibility: hidden;
            transition: all 0.25s ease;
        }
        .confirm-modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }
        .confirm-modal-box {
            background: #fff;
            border-radius: 16px;
            padding: 32px;
            width: 420px;
            max-width: 90vw;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            transform: scale(0.9) translateY(10px);
            transition: transform 0.3s ease;
            text-align: center;
        }
        .confirm-modal-overlay.active .confirm-modal-box {
            transform: scale(1) translateY(0);
        }
        .confirm-modal-box .modal-icon {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: rgba(239, 68, 68, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
        }
        .confirm-modal-box .modal-icon i {
            font-size: 1.4rem;
            color: #dc3545;
        }
        .confirm-modal-box h5 {
            font-weight: 700;
            margin-bottom: 8px;
        }
        .confirm-modal-box p {
            color: #6c757d;
            font-size: 0.875rem;
            margin-bottom: 24px;
        }
        .confirm-modal-box .modal-actions {
            display: flex;
            gap: 12px;
            justify-content: center;
        }
        .confirm-modal-box .btn-cancel {
            background: #f8f9fa;
            color: #212529;
            padding: 10px 24px;
            border-radius: 8px;
            border: 1px solid #dae0e5;
            font-weight: 600;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.2s;
        }
        .confirm-modal-box .btn-cancel:hover { background: #e2e6ea; }
        .confirm-modal-box .btn-confirm-delete {
            background: #dc3545;
            color: #fff;
            padding: 10px 24px;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.2s;
        }
        .confirm-modal-box .btn-confirm-delete:hover {
            background: #c82333;
        }
    </style>

    @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- ─── Navbar ─── -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light" id="main-navbar">
        <!-- Left links -->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button" id="sidebar-toggle-btn">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ url('/dashboard') }}" class="nav-link">Home</a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ route('frontend.index') }}" class="nav-link text-primary font-weight-bold"><i class="fas fa-globe mr-1"></i> View Website</a>
            </li>
        </ul>

        <!-- Right links -->
        <ul class="navbar-nav ml-auto">
            <!-- Notifications -->
            <li class="nav-item dropdown">
                <a class="nav-link" data-toggle="dropdown" href="#">
                    <i class="far fa-bell"></i>
                    <span class="badge badge-warning navbar-badge">3</span>
                </a>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                    <span class="dropdown-header" style="font-weight: 700;">3 Notifications</span>
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item" style="font-size: 0.8125rem;">
                        <i class="fas fa-box mr-2 text-primary"></i> 4 new products added
                        <span class="float-right text-muted text-sm">3 mins</span>
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item" style="font-size: 0.8125rem;">
                        <i class="fas fa-tags mr-2 text-success"></i> 2 new categories
                        <span class="float-right text-muted text-sm">12 hrs</span>
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item dropdown-footer" style="color: var(--primary); font-weight: 600;">See All Notifications</a>
                </div>
            </li>

            <!-- Fullscreen -->
            <li class="nav-item">
                <a class="nav-link" data-widget="fullscreen" href="#" role="button" id="fullscreen-btn">
                    <i class="fas fa-expand-arrows-alt"></i>
                </a>
            </li>

            <!-- User Dropdown Menu -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#">
                    <i class="fas fa-user-circle"></i> {{ auth()->check() ? auth()->user()->name : 'Account' }}
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    <a href="{{ route('profile.view') }}" class="dropdown-item">
                        <i class="fas fa-user mr-2"></i> Profile
                    </a>
                    <a href="{{ route('profile.edit', auth()->user() ?? 1) }}" class="dropdown-item">
                        <i class="fas fa-user-edit mr-2"></i> Update Profile
                    </a>
                    <a href="{{ route('form.password') }}" class="dropdown-item">
                        <i class="fas fa-key mr-2"></i> Change Password
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="{{ route('logout') }}" class="dropdown-item text-danger">
                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                    </a>
                </div>
            </li>
        </ul>
    </nav>
    <!-- /.navbar -->

    <!-- ─── Sidebar ─── -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <!-- Brand -->
        <a href="{{ url('/dashboard') }}" class="brand-link">
            <img src="https://adminlte.io/themes/v3/dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
            <span class="brand-text font-weight-light">AdminLTE 3</span>
        </a>

        <!-- Sidebar -->
        <div class="sidebar">
            <!-- User panel -->
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <img src="https://adminlte.io/themes/v3/dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
                </div>
                <div class="info">
                    <a href="{{ route('profile.view') }}" class="d-block">{{ auth()->check() ? auth()->user()->name : 'Administrator' }}</a>
                </div>
            </div>

            <!-- Menu -->
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                    <li class="nav-item mb-3 mt-2">
                        <a href="{{ url('/') }}" class="nav-link" style="background: linear-gradient(135deg, #007bff, #0056b3); color: white; box-shadow: 0 4px 10px rgba(0,123,255,0.3);">
                            <i class="nav-icon fas fa-external-link-alt"></i>
                            <p class="font-weight-bold">View Website</p>
                        </a>
                    </li>

                    <li class="nav-header">MAIN</li>

                    <li class="nav-item" id="nav-dashboard">
                        <a href="{{ url('/dashboard') }}" class="nav-link {{ Request::is('dashboard*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-header">MANAGEMENT</li>

                    <li class="nav-item" id="nav-products">
                        <a href="{{ url('/product') }}" class="nav-link {{ Request::is('product*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-shopping-bag"></i>
                            <p>Products</p>
                        </a>
                    </li>

                    <li class="nav-item" id="nav-categories">
                        <a href="{{ url('/category') }}" class="nav-link {{ Request::is('category*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-layer-group"></i>
                            <p>Categories</p>
                        </a>
                    </li>

                </ul>
            </nav>
        </div>
    </aside>

    <!-- ─── Content Wrapper ─── -->
    <div class="content-wrapper">
        <!-- Content Header -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">
                            @yield('page_heading')
                            @if(!View::hasSection('page_heading'))
                                @if(Request::is('product*'))
                                    Product Management
                                @elseif(Request::is('category*'))
                                    Category Management
                                @else
                                    Dashboard
                                @endif
                            @endif
                        </h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            @yield('breadcrumb')
                            @if(!View::hasSection('breadcrumb'))
                                <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                                <li class="breadcrumb-item active">
                                    @if(Request::is('product*')) Products
                                    @elseif(Request::is('category*')) Categories
                                    @else Dashboard
                                    @endif
                                </li>
                            @endif
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                @yield("content")
            </div>
        </section>
    </div>

    <!-- ─── Footer ─── -->
    <footer class="main-footer">
        <div class="float-right d-none d-sm-inline">
            <b>Version</b> 3.2.0
        </div>
        <strong>Copyright &copy; 2014-2021 <a href="https://adminlte.io">AdminLTE.io</a>.</strong> All rights reserved.
    </footer>

    <!-- ─── Delete Confirmation Modal ─── -->
    <div class="confirm-modal-overlay" id="deleteConfirmModal">
        <div class="confirm-modal-box">
            <div class="modal-icon">
                <i class="fas fa-trash-alt"></i>
            </div>
            <h5>Delete this item?</h5>
            <p>This action cannot be undone. The item will be permanently removed from the system.</p>
            <div class="modal-actions">
                <button class="btn-cancel" id="deleteModalCancel">Cancel</button>
                <button class="btn-confirm-delete" id="deleteModalConfirm">Yes, Delete</button>
            </div>
        </div>
    </div>

</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<script>
    // ─── Global delete confirmation modal ───
    let deleteTargetForm = null;
    window.confirmDelete = function(button) {
        deleteTargetForm = $(button).closest('form');
        $('#deleteConfirmModal').addClass('active');
    };
    $('#deleteModalCancel').on('click', function() {
        $('#deleteConfirmModal').removeClass('active');
        deleteTargetForm = null;
    });
    $('#deleteModalConfirm').on('click', function() {
        if (deleteTargetForm) {
            deleteTargetForm.submit();
        }
        $('#deleteConfirmModal').removeClass('active');
    });
    // Close on overlay click
    $('#deleteConfirmModal').on('click', function(e) {
        if (e.target === this) {
            $(this).removeClass('active');
            deleteTargetForm = null;
        }
    });
</script>

@stack('scripts')
</body>
</html>
