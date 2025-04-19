@props(['employer', 'width' => 150])

<x-panel class="flex gap-x-6">
   <div>
       <x-employer-logo :$employer :$width/>
   </div>

    <div  class="mt-5 flex-1 flex flex-col">
        <a href="{{ route('employers.show', $employer->id)  }}" class="font-bold text-2xl mt group-hover:text-blue-400 transition-colors duration-300">
            {{ $employer->name }}
        </a>
        <p class="mt-3 self-start text-gray-400">Count Of Job Ads: {{ $employer->jobs->count() }}</p>
    </div>

    <div>
        <p class="self-start text-blue-400/50">
            Registered on the website since {{ $employer->created_at->year }}
        </p>
    </div>


</x-panel>
