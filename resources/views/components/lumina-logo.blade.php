@props([
    'href' => null,
    'showText' => true,
    'light' => false,
    'size' => 'md',
])

@php
    $sizeClass = match ($size) {
        'sm' => 'width: 30px; height: 30px;',
        'lg' => 'width: 56px; height: 56px;',
        default => 'width: 38px; height: 38px;',
    };

    $fontSize = match ($size) {
        'sm' => '18px',
        'lg' => '28px',
        default => '22px',
    };
@endphp

<a href="{{ $href ?? route('admin.dashboard') }}" {{ $attributes->merge(['class' => 'd-inline-flex align-items-center gap-2 text-decoration-none lumina-brand']) }} aria-label="LUMINA - Beranda">
    <img src="{{ asset('images/lumina-mark.svg') }}" alt="Logo LUMINA" style="{{ $sizeClass }} flex-shrink: 0;">
    @if($showText)
        <span class="lumina-wordmark lh-1" style="font-size: {{ $fontSize }}; color: {{ $light ? '#ffffff' : '#1F2937' }};">
            LUMINA
        </span>
    @endif
</a>
