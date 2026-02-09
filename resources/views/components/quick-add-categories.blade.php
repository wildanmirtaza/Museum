{{-- Quick Add Categories Component --}}
@props(['categories'])

<div class="row g-3">
    @foreach ($categories as $category)
        <div class="col-md-6 col-lg-4 col-xl-3">
            <div class="card h-100 category-card border-{{ $category['color'] }} border-opacity-50">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span
                            class="category-badge bg-{{ $category['color'] }} bg-opacity-10 text-{{ $category['color'] }}">
                            {{ $category['label'] }}
                        </span>
                    </div>
                    <button class="btn btn-{{ $category['color'] }} w-100" type="button"
                        onclick="openInstitusiModal('{{ $category['key'] }}', '{{ $category['label'] }}', '{{ $category['color'] }}')">
                        Tambah {{ $category['label'] }}
                    </button>
                </div>
            </div>
        </div>
    @endforeach

    <div class="col-md-6 col-lg-4 col-xl-3">
        <div class="card h-100 category-card border-success border-opacity-50">
            <div class="card-body p-3 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="category-badge bg-success bg-opacity-10 text-success">
                        Gratis
                    </span>
                </div>
                <button class="btn btn-success w-100" type="button" onclick="openGratisModal()">
                    Tambah Gratis
                </button>
            </div>
        </div>
    </div>
</div>
