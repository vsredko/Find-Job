@props(['tag', 'size' => 'base'])

@php
    $classes = 'font-bold bg-white/10 hover:bg-blue-400 rounded-xl transition-colors duration-300';

    if($size === 'base') {
        $classes .= ' text-sm px-5 py-1';
    }

    if($size === 'small') {
        $classes .= ' text-2xs px-3 py-1';
    }
@endphp

<a href="{{ route('search.tags', $tag->name) }}" class="{{ $classes }}">{{ $tag->name }}</a>
