<x-layout>
    <x-page-heading>{{ $employer->name }}</x-page-heading>

    <div class="space-y-6">
        <div>
            {{$jobs->onEachSide(1)->links('components.pagination')}}
        </div>

        @foreach($jobs as $job)
            <x-job-card-wide :$job :has-edit="true"/>
        @endforeach

        <div>
            {{$jobs->onEachSide(1)->links('components.pagination')}}
        </div>
    </div>
</x-layout>
