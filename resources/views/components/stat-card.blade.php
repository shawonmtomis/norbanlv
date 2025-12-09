<div class="stat-card {{ $gradient }}">
    <div>
        <div class="stat-title">{{ $title }}</div>

        <div class="stat-value">
            {{ is_numeric($value) ? number_format($value, 2) : $value }}
        </div>

        @if($unit)
            <div class="stat-unit">{{ $unit }}</div>
        @endif
    </div>

    <div class="stat-icon">
        <i class="{{ $icon }} text-white"></i>
    </div>
</div>

<style>
    .stat-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-radius: 12px;
        padding: 16px;
        height: 110px;
        color: #fff;
        box-shadow: 0 6px 18px rgba(0,0,0,0.12);
    }

    .stat-title {
        font-size: 14px;
        opacity: 0.85;
    }

    .stat-value {
        font-size: 22px;
        font-weight: 700;
        margin-top: 2px;
    }

    .stat-unit {
        font-size: 13px;
        opacity: 0.9;
        margin-top: -3px;
    }

    .stat-icon {
        font-size: 34px;
        opacity: 0.9;
    }

    .g-primary   { background: linear-gradient(135deg, #3b82f6, #1e40af); }
    .g-info      { background: linear-gradient(135deg, #06b6d4, #0e7490); }
    .g-warning   { background: linear-gradient(135deg, #f59e0b, #b45309); }
    .g-success   { background: linear-gradient(135deg, #22c55e, #166534); }
    .g-danger    { background: linear-gradient(135deg, #ef4444, #991b1b); }
    .g-dark      { background: linear-gradient(135deg, #3f3f46, #18181b); }
    .g-secondary { background: linear-gradient(135deg, #6b7280, #374151); }
</style>
