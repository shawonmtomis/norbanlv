<!-- Sidenav Menu Start -->
<div class="sidenav-menu">

    <!-- Brand Logo -->
    <a href="/" class="logo">
        <span class="logo logo-light">
            <span class="logo-lg"><img src="/images/logo.png" alt="logo"></span>
            <span class="logo-sm"><img src="/images/logo-sm.png" alt="small logo"></span>
        </span>

        <span class="logo logo-dark">
            <span class="logo-lg"><img src="/images/logo-black.png" alt="dark logo"></span>
            <span class="logo-sm"><img src="/images/logo-sm.png" alt="small logo"></span>
        </span>
    </a>

    <!-- Sidebar Hover Menu Toggle Button -->
    <button class="button-on-hover">
        <i class="ti ti-menu-4 fs-22 align-middle"></i>
    </button>

    <!-- Full Sidebar Menu Close Button -->
    <button class="button-close-offcanvas">
        <i class="ti ti-x align-middle"></i>
    </button>

    <div class="scrollbar" data-simplebar>

        <!-- User -->
        <div class="sidenav-user">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <a href="<?php echo e(route('users.show', Auth::id())); ?>" class="link-reset">
                        <img src="<?php echo e(Auth::user()->photo ? asset('storage/' . Auth::user()->photo) : '/images/users/user-2.jpg'); ?>" alt="user-image" class="rounded-circle mb-2 avatar-md">
                        <span class="sidenav-user-name fw-bold"><?php echo e(Auth::user()->name ?? 'Guest User'); ?></span>
                        <span class="fs-12 fw-semibold"><?php echo e(Auth::user()->designation->name ?? 'User'); ?></span>
                    </a>
                </div>
                <div>
                    <a class="dropdown-toggle drop-arrow-none link-reset sidenav-user-set-icon" data-bs-toggle="dropdown" data-bs-offset="0,12" href="#!" aria-haspopup="false" aria-expanded="false">
                        <i class="ti ti-settings fs-24 align-middle ms-1"></i>
                    </a>

                    <div class="dropdown-menu">
                        <!-- Header -->
                        <div class="dropdown-header noti-title">
                            <h6 class="text-overflow m-0">Welcome back!</h6>
                        </div>

                        <!-- My Profile -->
                        <a href="<?php echo e(route('users.show', Auth::id())); ?>" class="dropdown-item">
                            <i class="ti ti-user-circle me-2 fs-17 align-middle"></i>
                            <span class="align-middle">Profile</span>
                        </a>

                        <!-- Notifications -->
                        <a href="javascript:void(0);" class="dropdown-item">
                            <i class="ti ti-bell-ringing me-2 fs-17 align-middle"></i>
                            <span class="align-middle">Notifications</span>
                        </a>

                        <!-- Wallet -->
                        <a href="javascript:void(0);" class="dropdown-item">
                            <i class="ti ti-credit-card me-2 fs-17 align-middle"></i>
                            <span class="align-middle">Balance: <span class="fw-semibold">$985.25</span></span>
                        </a>

                    </div>
                </div>
            </div>
        </div>
        <!--- Sidenav Menu -->
        <ul class="side-nav">
            <li class="side-nav-item">
                <a data-bs-toggle="collapse" href="#orderSummaryMenu" aria-expanded="false" aria-controls="orderSummaryMenu" class="side-nav-link">
                    <span class="menu-icon"><i class="ti ti-file-text"></i></span>
                    <span class="menu-text">Order Summary</span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="orderSummaryMenu">
                    <ul class="sub-menu">
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('order-summary.index')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-list"></i></span>
                                <span class="menu-text">View All</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('order-summary.create')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-plus"></i></span>
                                <span class="menu-text">Create New</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('order-summary.reports.index')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-dashboard"></i></span>
                                <span class="menu-text">Report Dashboard</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('order-summary.reports.ldd-summary')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-calendar-clock"></i></span>
                                <span class="menu-text">LDD Pending Summary</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('order-summary.reports.rfi-summary')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-file-alert"></i></span>
                                <span class="menu-text">RFI Pending Summary</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('order-summary.reports.buyer-month-wise')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-table"></i></span>
                                <span class="menu-text">Buyer Month Wise</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <ul class="side-nav">
            <li class="side-nav-item">
                <a data-bs-toggle="collapse" href="#sidebarKnitWoven" aria-expanded="false" aria-controls="sidebarKnitWoven" class="side-nav-link">
                    <span class="menu-icon"><i class="ti ti-file-text"></i></span>
                    <span class="menu-text">Knit Woven</span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="sidebarKnitWoven">
                    <ul class="sub-menu">
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('requisitions.knit-woven.index')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-list"></i></span>
                                <span class="menu-text">View All Requisition</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('requisitions.knit-woven.create')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-plus"></i></span>
                                <span class="menu-text">Add New Requisition</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('requisitions.knit-woven.pivot')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-layout-grid"></i></span>
                                <span class="menu-text">Yarn Budget</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('requisitions.knit-woven.pivot.finalized.index')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-layout-grid"></i></span>
                                <span class="menu-text">Budget Finalized</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="side-nav-item">
                <a data-bs-toggle="collapse" href="#sidebarAccessoriesRequisition" aria-expanded="false" aria-controls="sidebarAccessoriesRequisition" class="side-nav-link">
                    <span class="menu-icon"><i class="ti ti-box-multiple"></i></span>
                    <span class="menu-text">Accessories Requisition</span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="sidebarAccessoriesRequisition">
                    <ul class="sub-menu">
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('accessoriesrequisition.requisitions.index')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-list"></i></span>
                                <span class="menu-text">View All Requisition</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('accessoriesrequisition.requisitions.create')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-plus"></i></span>
                                <span class="menu-text">Add New Requisition</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <li class="side-nav-item">
                <a data-bs-toggle="collapse" href="#sidebarImportExport" aria-expanded="false" aria-controls="sidebarImportExport" class="side-nav-link">
                    <span class="menu-icon"><i class="ti ti-file-export"></i></span>
                    <span class="menu-text">Import Export Statement</span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="sidebarImportExport">
                    <ul class="sub-menu">
                            <li class="side-nav-item">
                                <a href="<?php echo e(route('import-export.files.index')); ?>" class="side-nav-link">
                                <span class="menu-text">View All Files</span>
                                </a>
                            </li>
                            <li class="side-nav-item">
                                <a href="<?php echo e(route('import-export.files.create')); ?>" class="side-nav-link">
                                <span class="menu-text">Add New File</span>
                           </a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="side-nav-item">
                <a data-bs-toggle="collapse" href="#sidebarAssetManagement" aria-expanded="false" aria-controls="sidebarAssetManagement" class="side-nav-link">
                    <span class="menu-icon"><i class="ti ti-device-desktop"></i></span>
                    <span class="menu-text">Asset Management</span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="sidebarAssetManagement">
                    <ul class="sub-menu">
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('assets.index')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-devices"></i></span>
                                <span class="menu-text">All Assets</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('assets.create')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-plus"></i></span>
                                <span class="menu-text">Add Asset</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('asset-types.index')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-category"></i></span>
                                <span class="menu-text">Asset Types</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('assignments.index')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-user-check"></i></span>
                                <span class="menu-text">Assignments</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('maintenance.index')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-tools"></i></span>
                                <span class="menu-text">Maintenance</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('audits.index')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-clipboard-check"></i></span>
                                <span class="menu-text">Audits</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('requests.index')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-file-plus"></i></span>
                                <span class="menu-text">Requests</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('vendors.index')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-building-store"></i></span>
                                <span class="menu-text">Vendors</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('depreciation.index')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-chart-line"></i></span>
                                <span class="menu-text">Depreciation</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <!-- Vehicle Management -->
            <li class="side-nav-item">
                <a data-bs-toggle="collapse" href="#sidebarVehicleManagement" aria-expanded="false" aria-controls="sidebarVehicleManagement" class="side-nav-link">
                    <span class="menu-icon"><i class="ti ti-car"></i></span>
                    <span class="menu-text">Vehicle Management</span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="sidebarVehicleManagement">
                    <ul class="sub-menu">
                        <!-- Dashboard -->
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('vehicle.dashboard')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-dashboard"></i></span>
                                <span class="menu-text">Dashboard</span>
                            </a>
                        </li>

                        <!-- Master Data -->
                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#vehicleMasterData" aria-expanded="false" aria-controls="vehicleMasterData" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-database"></i></span>
                                <span class="menu-text">Master Data</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="vehicleMasterData">
                                <ul class="sub-menu">
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('vehicles.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-car"></i></span>
                                            <span class="menu-text">Vehicles</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('vehicle.drivers.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-user-circle"></i></span>
                                            <span class="menu-text">Drivers</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('vehicle.customers.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-building"></i></span>
                                            <span class="menu-text">Customers</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <!-- Trip / Rent Management -->
                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#vehicleTrips" aria-expanded="false" aria-controls="vehicleTrips" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-route"></i></span>
                                <span class="menu-text">Trip / Rent</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="vehicleTrips">
                                <ul class="sub-menu">
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('vehicle.trips.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-list"></i></span>
                                            <span class="menu-text">All Trips</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('vehicle.trips.create')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-plus"></i></span>
                                            <span class="menu-text">Create Trip</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('vehicle.daily-runs.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-calendar-stats"></i></span>
                                            <span class="menu-text">Daily KM Runs</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <!-- Billing & Invoice -->
                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#vehicleBilling" aria-expanded="false" aria-controls="vehicleBilling" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-receipt"></i></span>
                                <span class="menu-text">Billing & Invoice</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="vehicleBilling">
                                <ul class="sub-menu">
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('vehicle.rate-cards.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-calculator"></i></span>
                                            <span class="menu-text">Rate Cards</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('vehicle.invoices.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-file-invoice"></i></span>
                                            <span class="menu-text">Invoices</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('vehicle.invoices.create')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-file-plus"></i></span>
                                            <span class="menu-text">Create Invoice</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <!-- Fuel Management -->
                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#vehicleFuel" aria-expanded="false" aria-controls="vehicleFuel" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-gas-station"></i></span>
                                <span class="menu-text">Fuel Management</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="vehicleFuel">
                                <ul class="sub-menu">
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('vehicle.fuel.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-list"></i></span>
                                            <span class="menu-text">Fuel Logs</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('vehicle.fuel.create')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-plus"></i></span>
                                            <span class="menu-text">Add Fuel Entry</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <!-- Maintenance -->
                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#vehicleMaintenance" aria-expanded="false" aria-controls="vehicleMaintenance" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-tools"></i></span>
                                <span class="menu-text">Maintenance</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="vehicleMaintenance">
                                <ul class="sub-menu">
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('vehicle.maintenance.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-list"></i></span>
                                            <span class="menu-text">Maintenance Logs</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('vehicle.maintenance.create')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-plus"></i></span>
                                            <span class="menu-text">Add Maintenance</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('vehicle.maintenance.schedule')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-calendar-time"></i></span>
                                            <span class="menu-text">Maintenance Schedule</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <!-- Reports -->
                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#vehicleReports" aria-expanded="false" aria-controls="vehicleReports" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-chart-bar"></i></span>
                                <span class="menu-text">Reports</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="vehicleReports">
                                <ul class="sub-menu">
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('vehicle.reports.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-report"></i></span>
                                            <span class="menu-text">All Reports</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('vehicle.reports.trips')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-route"></i></span>
                                            <span class="menu-text">Trip Report</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('vehicle.reports.billing')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-receipt"></i></span>
                                            <span class="menu-text">Billing Report</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('vehicle.reports.fuel')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-gas-station"></i></span>
                                            <span class="menu-text">Fuel Report</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('vehicle.reports.maintenance')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-tools"></i></span>
                                            <span class="menu-text">Maintenance Report</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('vehicle.reports.cost')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-coin"></i></span>
                                            <span class="menu-text">Cost Report</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <!-- Settings -->
                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#vehicleSettings" aria-expanded="false" aria-controls="vehicleSettings" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-settings"></i></span>
                                <span class="menu-text">Settings</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="vehicleSettings">
                                <ul class="sub-menu">
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('vehicle.configuration.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-settings-2"></i></span>
                                            <span class="menu-text">Configuration</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('vehicle.rate-cards.create')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-calculator"></i></span>
                                            <span class="menu-text">Rate Card Setup</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    </ul>
                </div>
            </li>

            <!-- Daily Work Module -->
            <li class="side-nav-item">
                <a data-bs-toggle="collapse" href="#sidebarDailyWork" aria-expanded="false" aria-controls="sidebarDailyWork" class="side-nav-link">
                    <span class="menu-icon"><i class="ti ti-clipboard-check"></i></span>
                    <span class="menu-text">Daily Work</span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="sidebarDailyWork">
                    <ul class="sub-menu">
                        <!-- My Work -->
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('viewAny', App\Models\DailyWork::class)): ?>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('daily-work.index')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-list"></i></span>
                                <span class="menu-text">My Work</span>
                            </a>
                        </li>
                        <?php endif; ?>

                        <!-- Team Work -->
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('viewTeam', App\Models\DailyWork::class)): ?>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('daily-work.team')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-users"></i></span>
                                <span class="menu-text">Team Work</span>
                            </a>
                        </li>
                        <?php endif; ?>

                        <!-- Approve Work -->
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('approve', App\Models\DailyWork::class)): ?>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('daily-work.approvals')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-check-circle"></i></span>
                                <span class="menu-text">Approve Work</span>
                            </a>
                        </li>
                        <?php endif; ?>

                        <!-- Reports -->
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('viewReports', App\Models\DailyWork::class)): ?>
                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#dailyWorkReports" aria-expanded="false" aria-controls="dailyWorkReports" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-chart-bar"></i></span>
                                <span class="menu-text">Reports</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="dailyWorkReports">
                                <ul class="sub-menu">
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('daily-work.reports.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-report"></i></span>
                                            <span class="menu-text">All Reports</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </li>

            <!-- Chat links -->
            <li class="side-nav-item">
                <a href="<?php echo e(route('nchat.index')); ?>" class="side-nav-link">
                    <span class="menu-icon"><i class="ti ti-message-circle"></i></span>
                    <span class="menu-text" data-lang="official chat">Official Chat</span>
                </a>
            </li>
            <li class="side-nav-item">
                <a data-bs-toggle="collapse" href="#sidebarEmail" aria-expanded="false" aria-controls="sidebarEmail" class="side-nav-link">
                    <span class="menu-icon"><i class="ti ti-mail"></i></span>
                    <span class="menu-text" data-lang="email">Official Email</span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="sidebarEmail">
                    <ul class="sub-menu">
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('third', ['apps', 'email' ,'inbox'])); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-inbox"></i></span>
                                <span class="menu-text" data-lang="email-inbox">Inbox</span>
                            </a>
                        </li>
                            <li class="side-nav-item">
                            <a href="<?php echo e(route('third', ['apps', 'email' ,'compose'])); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-edit"></i></span>
                                <span class="menu-text" data-lang="email-compose">Compose</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="side-nav-item">
                <a data-bs-toggle="collapse" href="#sidebarSystem" aria-expanded="false" aria-controls="sidebarSystem" class="side-nav-link">
                    <span class="menu-icon"><i class="ti ti-settings"></i></span>
                    <span class="menu-text">System Management</span>
                    <span class="menu-arrow"></span>

                </a>
                <div class="collapse" id="sidebarSystem">
                    <ul class="sub-menu">
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('system.factories.index')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-building-factory"></i></span>
                                <span class="menu-text">Factories</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('system.suppliers.index')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-building-store"></i></span>
                                <span class="menu-text">Suppliers</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('system.suppliers.statistics')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-building-store"></i></span>
                                <span class="menu-text">Suppliers Report</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('system.locations.index')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-map-pin"></i></span>
                                <span class="menu-text">Locations</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('system.departments.index')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-building"></i></span>
                                <span class="menu-text">Departments</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('system.designations.index')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-badge"></i></span>
                                <span class="menu-text">Designations</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('system.buyers.index')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-users"></i></span>
                                <span class="menu-text">Buyers</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('system.brands.index')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-tag"></i></span>
                                <span class="menu-text">Brands</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('system.depts.index')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-users-group"></i></span>
                                <span class="menu-text">Buyer Department</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('system.classes.index')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-book"></i></span>
                                <span class="menu-text">Classes</span>
                            </a>
                        </li>

                        <li class="side-nav-item">
                            <a href="<?php echo e(route('system.banks.index')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-building-bank"></i></span>
                                <span class="menu-text">Banks</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="side-nav-item">
                <a data-bs-toggle="collapse" href="#sidebarBaseModule" aria-expanded="false" aria-controls="sidebarBaseModule" class="side-nav-link">
                        <span class="menu-icon"><i class="ti ti-package"></i></span>
                        <span class="menu-text" data-lang="Base Module"> Base Module </span>
                        <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="sidebarBaseModule">
                    <ul class="sub-menu">
                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarStyleBase" aria-expanded="false" aria-controls="sidebarStyleBase" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-palette"></i></span>
                                <span class="menu-text">Style Management</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="sidebarStyleBase">
                                <ul class="sub-menu">
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('style.order-types.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-list-check"></i></span>
                                            <span class="menu-text">Order Types</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('style.items.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-shirt"></i></span>
                                            <span class="menu-text">Items</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('style.seasons.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-calendar-time"></i></span>
                                            <span class="menu-text">Seasons</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarStylingDetailsBase" aria-expanded="false" aria-controls="sidebarStylingDetailsBase" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-sparkles"></i></span>
                                <span class="menu-text">Styling Details</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="sidebarStylingDetailsBase">
                                <ul class="sub-menu">
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('stylingdetails.embellishments.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-star"></i></span>
                                            <span class="menu-text">Embellishments</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('stylingdetails.zippers.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-grip-vertical"></i></span>
                                            <span class="menu-text">Zippers</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('stylingdetails.buttons.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-circle-dot"></i></span>
                                            <span class="menu-text">Buttons</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('stylingdetails.woven-trims.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-ribbon"></i></span>
                                            <span class="menu-text">Woven Trims</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('stylingdetails.import-items.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-import"></i></span>
                                            <span class="menu-text">Import Items</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('stylingdetails.fabric-types.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-fold"></i></span>
                                            <span class="menu-text">Fabric Types</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarFabricsBase" aria-expanded="false" aria-controls="sidebarFabricsBase" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-texture"></i></span>
                                <span class="menu-text">Fabrics</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="sidebarFabricsBase">
                                <ul class="sub-menu">
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('fabrics.aops.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-brush"></i></span>
                                            <span class="menu-text">AOPs</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('fabrics.compositions.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-molecule"></i></span>
                                            <span class="menu-text">Compositions</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('fabrics.dye-types.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-paint"></i></span>
                                            <span class="menu-text">Dye Types</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('fabrics.fabric-finish-types.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-wand"></i></span>
                                            <span class="menu-text">Fabric Finish Types</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('fabrics.fabric-statuses.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-circle-check"></i></span>
                                            <span class="menu-text">Fabric Statuses</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('fabrics.fabric-types.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-fold"></i></span>
                                            <span class="menu-text">Fabric Types</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('fabrics.sustainabilities.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-leaf"></i></span>
                                            <span class="menu-text">Sustainabilities</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('fabrics.wash-info-at-garmentings.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-wash"></i></span>
                                            <span class="menu-text">Wash Info At Garmentings</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarPriceAndPurchaseBase" aria-expanded="false" aria-controls="sidebarPriceAndPurchaseBase" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-currency-dollar"></i></span>
                                <span class="menu-text">Price And Purchase</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="sidebarPriceAndPurchaseBase">
                                <ul class="sub-menu">
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('priceandpurchase.price-statuses.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-graph"></i></span>
                                            <span class="menu-text">Price Statuses</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('priceandpurchase.short-order-statuses.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-clock-check"></i></span>
                                            <span class="menu-text">Short Order Statuses</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarYarnsBase" aria-expanded="false" aria-controls="sidebarYarnsBase" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-ball-football"></i></span>
                                <span class="menu-text">Yarns</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="sidebarYarnsBase">
                                <ul class="sub-menu">
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('yarns.yarn-mill-names.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-building-factory"></i></span>
                                            <span class="menu-text">Yarn Mill Names</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('yarns.yarn-statuses.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-checkbox"></i></span>
                                            <span class="menu-text">Yarn Statuses</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('yarns.yarn-counts.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-numbers"></i></span>
                                            <span class="menu-text">Yarn Counts</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('yarns.yarn-types.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-category"></i></span>
                                            <span class="menu-text">Yarn Types</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('yarns.gsms.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-weight"></i></span>
                                            <span class="menu-text">GSMs</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarTrimsBase" aria-expanded="false" aria-controls="sidebarTrimsBase" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-scissors"></i></span>
                                <span class="menu-text">Trims</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="sidebarTrimsBase">
                                <ul class="sub-menu">
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('trims.trim-statuses.index')); ?>" class="side-nav-link">
                                            <span class="menu-text">Trim Statuses</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarSampleStatusBase" aria-expanded="false" aria-controls="sidebarSampleStatusBase" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-test-pipe"></i></span>
                                <span class="menu-text">Sample Status</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="sidebarSampleStatusBase">
                                <ul class="sub-menu">
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('samplestatus.base-hanger-statuses.index')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-hanger"></i></span>
                                <span class="menu-text">Base Hanger Status</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('samplestatus.first-proto-statuses.index')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-numbers"></i></span>
                                <span class="menu-text">1st / Proto Status</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('samplestatus.print-embr-soff-statuses.index')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-printer"></i></span>
                                <span class="menu-text">Print/Embr. S/Off Status</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('samplestatus.black-ss-fit-statuses.index')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-shirt"></i></span>
                                <span class="menu-text">Black SS / Fit Status</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('samplestatus.test-sample-statuses.index')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-microscope"></i></span>
                                <span class="menu-text">Test Sample Status</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('samplestatus.gss-pp-statuses.index')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-clipboard-check"></i></span>
                                <span class="menu-text">GSS/ PP STATUS</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('samplestatus.ffp-statuses.index')); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-certificate"></i></span>
                                <span class="menu-text">FFP Status</span>
                            </a>
                        </li>
                                </ul>
                            </div>
                        </li>
                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarProductionsBase" aria-expanded="false" aria-controls="sidebarProductionsBase" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-assembly"></i></span>
                                <span class="menu-text">Productions</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="sidebarProductionsBase">
                                <ul class="sub-menu">
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('productions.production-file-statuses.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-file-text"></i></span>
                                            <span class="menu-text">Production File Status</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('productions.garment-production-statuses.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-shirt"></i></span>
                                            <span class="menu-text">Garment Production Status</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarBulkHangerBase" aria-expanded="false" aria-controls="sidebarBulkHangerBase" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-hanger-2"></i></span>
                                <span class="menu-text">Bulk Hanger</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="sidebarBulkHangerBase">
                                <ul class="sub-menu">
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('bulkhanger.bulk-hanger-statuses.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-hanger"></i></span>
                                            <span class="menu-text">Bulk Hanger Status</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarPODetailsBase" aria-expanded="false" aria-controls="sidebarPODetailsBase" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-file-invoice"></i></span>
                                <span class="menu-text">PO Details</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="sidebarPODetailsBase">
                                <ul class="sub-menu">
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('podetails.colors.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-palette"></i></span>
                                            <span class="menu-text">Colors</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarDelaySummaryBase" aria-expanded="false" aria-controls="sidebarDelaySummaryBase" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-clock-exclamation"></i></span>
                                <span class="menu-text">Delay Summary</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="sidebarDelaySummaryBase">
                                <ul class="sub-menu">
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('delaysummary.reprint-shipment-modes.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-truck"></i></span>
                                            <span class="menu-text">Reprint Shipment Modes</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarShipmentsBase" aria-expanded="false" aria-controls="sidebarShipmentsBase" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-truck-delivery"></i></span>
                                <span class="menu-text">Shipments</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="sidebarShipmentsBase">
                                <ul class="sub-menu">
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('shipments.shipment-modes.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-plane"></i></span>
                                            <span class="menu-text">Shipment Modes</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('shipments.shipout-conditions.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-file-text"></i></span>
                                            <span class="menu-text">Shipout Conditions</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('shipments.shipment-statuses.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-circle-check"></i></span>
                                            <span class="menu-text">Shipment Statuses</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('shipments.payment-rcvc-statuses.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-cash"></i></span>
                                            <span class="menu-text">Payment Rcvc Statuses</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarAccessoriesBase" aria-expanded="false" aria-controls="sidebarAccessoriesBase" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-hanger"></i></span>
                                <span class="menu-text">Accessories</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="sidebarAccessoriesBase">
                                <ul class="sub-menu">
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('accessories.accessories-item.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-components"></i></span>
                                            <span class="menu-text">Accessories Item</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('accessories.accessories-name.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-truck"></i></span>
                                            <span class="menu-text">Accessories Name</span>
                                        </a>
                                    <li class="side-nav-item">
                                        <a href="<?php echo e(route('accessories.accessories-unit.index')); ?>" class="side-nav-link">
                                            <span class="menu-icon"><i class="ti ti-ruler-measure"></i></span>
                                            <span class="menu-text">Accessories Unit</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="side-nav-item">
                <a data-bs-toggle="collapse" href="#sidebarUsers" aria-expanded="false" aria-controls="sidebarUsers" class="side-nav-link">
                    <span class="menu-icon"><i class="ti ti-users"></i></span>
                    <span class="menu-text" data-lang="Users Management"> Users Management </span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="sidebarUsers">
                    <ul class="sub-menu">
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('third', ['apps', 'users', 'users'])); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-user"></i></span>
                                <span class="menu-text" data-lang="users">Users</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('third', ['apps', 'users', 'roles'])); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-users"></i></span>
                                <span class="menu-text" data-lang="roles">Roles</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('third', ['apps', 'users', 'permissions'])); ?>" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-key"></i></span>
                                <span class="menu-text" data-lang="permissions">Permissions</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <li class="side-nav-item">
                <a data-bs-toggle="collapse" href="#sidebarProjects" aria-expanded="false" aria-controls="sidebarProjects" class="side-nav-link">
                    <span class="menu-icon"><i class="ti ti-briefcase"></i></span>
                    <span class="menu-text" data-lang="projects"> Projects </span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="sidebarProjects">
                    <ul class="sub-menu">
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('third', ['apps', 'projects', 'index'])); ?>" class="side-nav-link">
                                <span class="menu-text" data-lang="projects">My Projects</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('third', ['apps', 'projects', 'list'])); ?>" class="side-nav-link">
                                <span class="menu-text" data-lang="projects-list">Projects List</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('third', ['apps', 'projects', 'details'])); ?>" class="side-nav-link">
                                <span class="menu-text" data-lang="project-details">View Project</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('third', ['apps', 'projects', 'kanban'])); ?>" class="side-nav-link">
                                <span class="menu-text" data-lang="project-kanban">Kanban Board</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('third', ['apps', 'projects', 'team-board'])); ?>" class="side-nav-link">
                                <span class="menu-text" data-lang="project-team-board">Team Board</span>
                            </a>
                        </li>
                        <li class="side-nav-item">
                            <a href="<?php echo e(route('third', ['apps', 'projects', 'activity'])); ?>" class="side-nav-link">
                                <span class="menu-text" data-lang="project-activity">Activity Steam</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
    </div>
</div>
<!-- Sidenav Menu End -->
<?php /**PATH C:\wamp64\www\norbanlv\resources\views/layouts/partials/sidenav.blade.php ENDPATH**/ ?>