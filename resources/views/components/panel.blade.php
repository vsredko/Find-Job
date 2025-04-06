@php
    $classes = 'p-4 bg-white/15 rounded-xl border border-transparent hover:border-blue-700 transition-colors duration-900 group';
@endphp

<div {{ $attributes(['class' => $classes]) }}>
    {{ $slot }}
</div>
