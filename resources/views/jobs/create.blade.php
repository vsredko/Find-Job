<x-layout>
    <x-page-heading>Create New Job</x-page-heading>

    <x-forms.form method="POST" action="{{ route('jobs.store') }}">
        <x-forms.input label="Title" name="title" placeholder="Engineer" required/>
        <x-forms.input label="Salary" name="salary" placeholder="$70,000 USD" required/>
        <x-forms.input label="Location" name="location" placeholder="Moscow City, Moscow" required/>

        <x-forms.select label="Schedule" name="schedule">
            <option class="bg-black/95">Part Time</option>
            <option class="bg-black/95">Full Time</option>
        </x-forms.select>
        <x-forms.input label="URL" name="url" placeholder="https://example.com/jobs/engineer-wanted" type="url" required/>
        <x-forms.input label="Tags (comma separated)" name="tags" placeholder="manager, HR, education"/>

        <x-forms.divider/>

        <x-forms.checkbox label="Feature (Costs Extra)" name="featured" />

        <x-forms.button>Publish</x-forms.button>
        <a href="{{ route("home") }}" class="bg-white/10 rounded border border-white/10 py-2 px-6 font-bold">Cancel</a>
    </x-forms.form>
</x-layout>
