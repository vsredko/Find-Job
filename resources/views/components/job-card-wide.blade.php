@props(['job'])

@php
    $featured = '';
    $width = 110;

    if ($job->featured) {
       $featured = 'border-6 border-l-green-800';
       $width = 130;
    }
@endphp

<x-panel class="flex gap-x-6 {{ $featured }}">
   <div>
       <x-employer-logo :employer="$job->employer" :$width/>
   </div>

    <div class="flex-1 flex flex-col">
        <a href="" class="self-start text-sm text-blue-400/50">{{ $job->employer->name }}</a>

        <h3 class="font-bold text-xl mt-3 group-hover:text-blue-400 transition-colors duration-300">
            <a href="{{ $job->url }}" target="_blank">
                {{ $job->title }}
            </a>
        </h3>
        <p class="text-sm mt-5 text-gray-400">{{ $job->salary }}</p>
    </div>

    <div class="">
        @foreach($job->tags as $tag)
            <x-tag :$tag/>
        @endforeach
    </div>
</x-panel>
