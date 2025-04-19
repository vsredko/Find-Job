<x-layout>
    <x-page-heading>Jobs</x-page-heading>

    <div class="space-y-6">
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
