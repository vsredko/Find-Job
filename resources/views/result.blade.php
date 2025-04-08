

<x-layout>
    <x-page-heading>Result Search</x-page-heading>

    <div class="space-y-6">
        @if(count($jobs) === 0)
            <p class="text-center text-2xl">Sorry! Nothing was found for the search: '{{$search}}'</p>
        @endif

        @foreach($jobs as $job)
            <x-job-card-wide :$job/>
        @endforeach
    </div>
</x-layout>
