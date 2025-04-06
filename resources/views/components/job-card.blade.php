@props(['job'])

<x-panel class="flex flex-col text-center">
    <div class="self-start text-sm text-blue-400/50">{{ $job->employer->name }}</div>

    <div class="py-8">
        <h3 class="text-xl font-bold group-hover:text-blue-400 transition-colors duration-300">{{ $job->title }}</h3>
        <p class="text-sm text-gray-400 mt-4">{{ $job->salary }}</p>
    </div>

    <div class="flex justify-between items-center mt-auto">
        <div>
            @foreach($job->tags as $tag)
                <x-tag :$tag size="small"/>
            @endforeach
        </div>

        <x-employer-logo :width="42" />
    </div>
</x-panel>

