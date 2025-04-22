@props(['hasScroll' => true])

@php
    if($hasScroll){
        $scroll = 'scrollToElement()';
    }

     if(! $hasScroll){
        $scroll = '';
    }
@endphp

<div x-data="{ show: true,
               scrollToElement: function() { this.$refs.statusMessage.scrollIntoView({ behavior: 'smooth', block: 'center' });
             }}">
    <p
        x-ref="statusMessage"
        x-show="show"
        x-transition
        x-init="setTimeout(() => show = false, 3000); {{ $scroll }}"
        {{ $attributes(['class' => 'text-sm text-green-600']) }}
    >
        {{ $slot }}
    </p>
</div>
