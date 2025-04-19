@props(['job'])

<x-panel class="flex flex-col text-center">
    <a href="{{ route('employers.show', $job->employer->id) }}" class="self-start text-sm text-blue-400/50">
        {{ $job->employer->name }}
    </a>

    <div class="py-8">
        <h3 class="text-xl font-bold group-hover:text-blue-400 transition-colors duration-300">
            <a href="{{ $job->url }}" target="_blank">
                {{ $job->title }}
            </a>
        </h3>
        <p class="text-sm text-gray-400 mt-4">{{ $job->salary }}</p>
    </div>

    <div class="flex justify-between items-center mt-auto">
        <div>
            @foreach($job->tags as $tag)
                <x-tag :$tag size="small"/>
            @endforeach
        </div>

        <x-employer-logo :employer="$job->employer" :width="42" />
    </div>
</x-panel>

