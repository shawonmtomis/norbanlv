@extends('layouts.vertical', ['title' => 'Import Export Files'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Import Export Statement', 'title' => 'Files Management'])

<!-- Filter-based Statistics -->
    <div class="row mb-3">

        <div class="col-xl-2 col-md-4 col-sm-6 mb-2">
            <x-stat-card 
                title="Total Order Qty" 
                :value="$filterStats['total_order_qty']"
                unit="Pcs"
                icon="ti ti-package"
                gradient="g-primary"
            />
        </div>

        <div class="col-xl-2 col-md-4 col-sm-6 mb-2">
            <x-stat-card 
                title="Total Order Value" 
                :value="$filterStats['total_order_value']"
                unit="USD"
                icon="ti ti-currency-dollar"
                gradient="g-info"
            />
        </div>

        <div class="col-xl-2 col-md-4 col-sm-6 mb-2">
            <x-stat-card 
                title="Total Yarn Required" 
                :value="$filterStats['total_yarn_required']"
                unit="Kgs"
                icon="ti ti-ball-yarn"
                gradient="g-warning"
            />
        </div>

        <div class="col-xl-2 col-md-4 col-sm-6 mb-2">
            <x-stat-card 
                title="Total Yarn Received" 
                :value="$filterStats['total_yarn_received']"
                unit="Kgs"
                icon="ti ti-check-circle"
                gradient="g-success"
            />
        </div>

        <div class="col-xl-2 col-md-4 col-sm-6 mb-2">
            <x-stat-card 
                title="Total BTB LC Qty" 
                :value="$filterStats['total_btb_lc_qty']"
                unit="Kgs"
                icon="ti ti-weight"
                gradient="g-dark"
            />
        </div>

        <div class="col-xl-2 col-md-4 col-sm-6 mb-2">
            <x-stat-card 
                title="Total BTB LC Value" 
                :value="$filterStats['total_btb_lc_value']"
                unit="USD"
                icon="ti ti-receipt"
                gradient="g-secondary"
            />
        </div>
    </div>
    <div class="row mb-4">

        <div class="col-xl-2 col-md-4 col-sm-6 mb-2">
            <x-stat-card 
                title="Total Export Qty" 
                :value="$filterStats['total_export_qty']"
                unit="Pcs"
                icon="ti ti-truck-delivery"
                gradient="g-primary"
            />
        </div>

        <div class="col-xl-2 col-md-4 col-sm-6 mb-2">
            <x-stat-card 
                title="Total Net Weight" 
                :value="$filterStats['total_net_weight']"
                unit="Kgs"
                icon="ti ti-scale"
                gradient="g-info"
            />
        </div>
        <div class="col-xl-2 col-md-4 col-sm-6 mb-2">
            <x-stat-card 
                title="Total Invoice Value" 
                :value="$filterStats['total_invoice_value']"
                unit="USD"
                icon="ti ti-file-invoice"
                gradient="g-warning"
            />
        </div>
        <div class="col-xl-2 col-md-4 col-sm-6 mb-2">
            <x-stat-card 
                title="Total Realized Amount" 
                :value="$filterStats['total_realized_amount']"
                unit="USD"
                icon="ti ti-circle-check"
                gradient="g-success"
            />
        </div>
        <div class="col-xl-2 col-md-4 col-sm-6 mb-2">
            <x-stat-card 
                title="Total Pending Realization" 
                :value="$filterStats['total_pending_realization']"
                unit="USD"
                icon="ti ti-clock"
                gradient="g-danger"
            />
        </div>
        <div class="col-xl-2 col-md-4 col-sm-6 mb-2">
            <x-stat-card 
                title="Total Short Realized" 
                :value="$filterStats['total_short_realized']"
                unit="USD"
                icon="ti ti-alert-triangle"
                gradient="g-dark"
            />
        </div>
    </div>
    <!-- Files Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <div class="col">
                            <h4 class="card-title mb-0">
                                <i class="ti ti-files me-2"></i>Files List
                            </h4>
                        </div>
                        <div class="col-auto ">
                            <a href="{{ route('import-export.files.create') }}" class="btn btn-primary btn-sm">
                                <i class="ti ti-plus me-1"></i>Add File
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="ti ti-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Filters -->
                    <form method="GET" class="mb-4">
                        <div class="row g-2 align-items-end">
                            <div class="col-md-2">
                                <label class="form-label">Search</label>
                                <input type="text" name="search" class="form-control form-control-sm" value="{{ request('search') }}" placeholder="File No, Job No, LC No, UD No...">
                            </div>
                            <div class="col-md-1">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select form-select-sm">
                                    <option value="">All Status</option>
                                    <option value="created" {{ request('status') == 'created' ? 'selected' : '' }}>Created</option>
                                    <option value="export_lc_opened" {{ request('status') == 'export_lc_opened' ? 'selected' : '' }}>Export LC Opened</option>
                                    <option value="btb_lc_opened" {{ request('status') == 'btb_lc_opened' ? 'selected' : '' }}>BTB LC Opened</option>
                                    <option value="yarn_received" {{ request('status') == 'yarn_received' ? 'selected' : '' }}>Yarn Received</option>
                                    <option value="export_bills_added" {{ request('status') == 'export_bills_added' ? 'selected' : '' }}>Export Bills Added</option>
                                    <option value="realization_completed" {{ request('status') == 'realization_completed' ? 'selected' : '' }}>Realization Completed</option>
                                    <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                                </select>
                            </div>
                            <div class="col-md-1">
                                <label class="form-label">Buyer</label>
                                <select name="buyer_id" class="form-select form-select-sm">
                                    <option value="">All Buyers</option>
                                    @foreach($buyers as $buyer)
                                        <option value="{{ $buyer->id }}" {{ request('buyer_id') == $buyer->id ? 'selected' : '' }}>{{ $buyer->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-1">
                                <label class="form-label">Bank</label>
                                <select name="bank_id" class="form-select form-select-sm">
                                    <option value="">All Banks</option>
                                    @foreach($banks as $bank)
                                        <option value="{{ $bank->id }}" {{ request('bank_id') == $bank->id ? 'selected' : '' }}>{{ $bank->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-1">
                                <label class="form-label">Factory</label>
                                <select name="factory_id" class="form-select form-select-sm">
                                    <option value="">All Factories</option>
                                    @foreach($factories as $factory)
                                        <option value="{{ $factory->id }}" {{ request('factory_id') == $factory->id ? 'selected' : '' }}>{{ $factory->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-1">
                                <label class="form-label">Date From</label>
                                <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}">
                            </div>
                            <div class="col-md-1">
                                <label class="form-label">Date To</label>
                                <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}">
                            </div>
                            <div class="col-md-1">
                                <label class="form-label">Per Page</label>
                                <select name="per_page" class="form-select form-select-sm">
                                    <option value="15" {{ request('per_page') == '15' ? 'selected' : '' }}>15</option>
                                    <option value="25" {{ request('per_page') == '25' ? 'selected' : '' }}>25</option>
                                    <option value="50" {{ request('per_page') == '50' ? 'selected' : '' }}>50</option>
                                    <option value="100" {{ request('per_page') == '100' ? 'selected' : '' }}>100</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="ti ti-search me-1"></i>Filter
                                    </button>
                                    <a href="{{ route('import-export.files.index') }}" class="btn btn-secondary btn-sm">
                                        <i class="ti ti-refresh me-1"></i>Clear
                                    </a>
                                    <a href="{{ route('import-export.files.index', array_merge(request()->all(), ['export' => 'excel'])) }}" class="btn btn-success btn-sm">
                                        <i class="ti ti-file-type-xls me-1"></i>Export Excel
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>

                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>File No</th>
                                    <th>Buyer</th>
                                    <th>Bank</th>
                                    <th>Job No</th>
                                    <th>Export LC No</th>
                                    <th>Order Qty</th>
                                    <th>Order Value</th>
                                    <th>Yarn Balance</th>
                                    <th>Export Balance</th>
                                    <th>Pending Realization</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($files as $file)
                                    @php
                                        $yarnBalance = $file->calculateYarnBalance();
                                        $exportBalance = $file->calculateExportBalance();
                                        $pendingRealization = $file->calculatePendingRealization();
                                    @endphp
                                    <tr>
                                        <td><strong>{{ $file->file_no }}</strong></td>
                                        <td>{{ $file->buyer ? $file->buyer->name : 'N/A' }}</td>
                                        <td>{{ $file->bank ? $file->bank->name : 'N/A' }}</td>
                                        <td>{{ $file->job_no ?? 'N/A' }}</td>
                                        <td>
                                            @if($file->exportLcs->count() > 0)
                                                @foreach($file->exportLcs as $exportLc)
                                                    <span class="badge bg-info me-1 mb-1">{{ $exportLc->export_lc_no }}</span>
                                                @endforeach
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>{{ number_format($file->exportLcs->sum('order_qty') ?: ($file->order_qty ?: 0)) }} Pcs</td>
                                        <td>${{ number_format($file->exportLcs->sum('order_value') ?: ($file->order_value ?: 0), 2) }}</td>
                                        <td>
                                            <span class="text-{{ $yarnBalance == 0 ? 'success' : ($file->getTotalYarnReceived() > 0 ? 'warning' : 'danger') }}">
                                                {{ number_format($yarnBalance, 2) }} Kgs
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-{{ $exportBalance == 0 ? 'success' : 'warning' }}">
                                                {{ number_format($exportBalance) }} Pcs
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-{{ $pendingRealization == 0 ? 'success' : ($file->getTotalRealizedAmount() > 0 ? 'warning' : 'danger') }}">
                                                ${{ number_format($pendingRealization, 2) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $file->status_badge }}">
                                                {{ ucfirst(str_replace('_', ' ', $file->status)) }}
                                            </span>
                                        </td>
                                        <td>{{ $file->created_at->format('d M Y') }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('import-export.files.show', $file) }}" class="btn btn-sm btn-primary" title="View Details">
                                                    <i class="ti ti-eye"></i>
                                                </a>
                                                <a href="{{ route('import-export.files.edit', $file) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                                    <i class="ti ti-pencil"></i>
                                                </a>
                                                <form action="{{ route('import-export.files.destroy', $file) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                        <i class="ti ti-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="13" class="text-center">No files found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-3">
                        {{ $files->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

