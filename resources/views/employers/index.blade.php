<x-layout>
    <x-page-heading>Employers</x-page-heading>

    <div class="space-y-6">
        <div>
            {{$employers->onEachSide(1)->links('components.pagination')}}
        </div>

        @foreach($employers as $employer)
            <x-employer-card-wide :$employer/>
        @endforeach

        <div>
            {{$employers->onEachSide(1)->links('components.pagination')}}
        </div>
    </div>
</x-layout>
