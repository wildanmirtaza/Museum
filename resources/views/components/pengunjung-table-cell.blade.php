{{-- Table Cell Component for Pengunjung --}}
@props(['value', 'category', 'tanggal', 'type' => 'regular'])

@if ($type === 'gratis')
    @if ($value > 0)
        <button class="btn btn-sm btn-link text-decoration-none p-0"
            onclick="openDetailCategory('{{ $tanggal }}', 'gratis')" data-bs-toggle="tooltip"
            title="Lihat detail Gratis">
            {{ $value }}
        </button>
    @else
        {{ $value }}
    @endif
@else
    @if ($value > 0)
        <button class="btn btn-sm btn-link text-decoration-none p-0"
            onclick="openDetailCategory('{{ $tanggal }}', '{{ $category }}')" data-bs-toggle="tooltip"
            title="Lihat detail {{ strtoupper($category) }}">
            {{ $value }}
        </button>
    @else
        {{ $value }}
    @endif
@endif
