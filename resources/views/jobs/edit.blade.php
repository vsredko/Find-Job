<x-layout>
    <x-page-heading>Edit Job: {{ $job->title }}</x-page-heading>

    <x-forms.form method="POST" action="{{ route('jobs.update', $job->id) }}">
        @method('PATCH')

        <x-forms.input label="Title" name="title" value="{{ $job->title }}" placeholder="Engineer" required/>
        <x-forms.input label="Salary" name="salary" value="{{ $job->salary }}" placeholder="$70,000 USD" required/>
        <x-forms.input label="Location" name="location" value="{{ $job->location }}" placeholder="Moscow City, Moscow" required/>

        <x-forms.select value="{{ $job->schedule }}" label="Schedule" name="schedule">
            @if($job->schedule === 'Full Time')
                <option class="bg-black/95" selected>Full Time</option>
                <option class="bg-black/95">Part Time</option>
            @endif

            @if($job->schedule === 'Part Time')
                <option class="bg-black/95">Full Time</option>
                <option class="bg-black/95" selected>Part Time</option>
            @endif
        </x-forms.select>

        <x-forms.input label="URL" name="url" value="{{ $job->url }}" placeholder="https://example.com/jobs/engineer-wanted" type="url" required/>

        <x-forms.input label="Tags (comma separated)" value="{{ $job->getTagsAsString() }}" name="tags" placeholder="manager, HR, education"/>

        <x-forms.divider/>
        @if($job->featured)
            <x-forms.checkbox label="Feature (Costs Extra)" name="featured" checked/>
        @endif

        @if(! $job->featured)
            <x-forms.checkbox label="Feature (Costs Extra)" name="featured"/>
        @endif

        <div class="flex justify-between mt-9">
            <div class="flex gap-3 ">
                <x-forms.button class="w-27 ">
                    Edit
                </x-forms.button>
                <a href="{{ route('employers.show', $job->employer->id) }}" class="bg-white/10 rounded border border-white/10 py-2 px-6 font-bold">
                    Cancel
                </a>
            </div>

            <x-forms.button form="delete-form" class="bg-red-500 w-27">Delete</x-forms.button>
        </div>
    </x-forms.form>

    <x-forms.form method="POST" action="{{ route('jobs.destroy', $job->id) }}" id="delete-form">
        @method('DELETE')
    </x-forms.form>
</x-layout>
