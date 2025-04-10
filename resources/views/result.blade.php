<x-layout>
    <x-page-heading>Result Search</x-page-heading>

    <div class="space-y-6">
        @if(count($jobs) === 0 && $search !== false)
            <p class="text-center text-2xl">Sorry! Nothing was found for the search: '{{$search}}'</p>
        @endif
        <div>
            {{$jobs->onEachSide(1)->links('components.pagination')}}
        </div>
        @foreach($jobs as $job)
            <x-job-card-wide :$job/>
        @endforeach
        <div>
            {{$jobs->onEachSide(1)->links('components.pagination')}}
        </div>
    </div>
</x-layout>
