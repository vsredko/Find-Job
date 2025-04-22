@props(['color' => 'white'])

<div class="inline-flex items-center gap-x-2">
    <span class="w-2 h-2 bg-{{$color}} inline-block rounded-xs"></span>

    <h3 class="font-bold text-lg text-{{$color}}">{{ $slot }}</h3>
</div>

