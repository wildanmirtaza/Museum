@props(['title', 'value', 'icon', 'color' => 'primary'])

<div class="col-md-4">
    <div class="card card-stat border-0 h-100">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h6 class="text-muted mb-2">{{ $title }}</h6>
                    <h2 class="fw-bold mb-0">{{ number_format($value ?? 0) }}</h2>
                </div>
                <div class="rounded-circle bg-{{ $color }} bg-opacity-10 p-3">
                    <i class="fas fa-{{ $icon }} fa-lg text-{{ $color }}"></i>
                </div>
            </div>
        </div>
    </div>
</div>
