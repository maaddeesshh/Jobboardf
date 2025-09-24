<x-layout>
    <x-breadcrumbs class="mb-4" :links="['My Jobs' => route('my-job.index'), 'Create' => '#']" />
    <x-card class="mb-8">
        <form action="{{ route('my-job.store') }}" method="POST">
            @csrf
            <div class="mb-4 grid grid-cols-2 gap-4">
                <div>
                    <label for="title" class="mb-2 block text-sm font-medium text-slate-900">Job Title</label>
                    <x-text-input name="title" />

                </div>
                <div>
                    <label for="location" class="mb-2 block text-sm font-medium text-slate-900">Location</label>
                    <x-text-input name="location" />

                </div>
                <div class="col-span-2">

                    <label for="salary" class="mb-2 block text-sm font-medium text-slate-900">Salary</label>
                    <x-text-input name="salary" type="number" />

                </div>
                <div class="col-span-2">
                    <label for="description" class="mb-2 block text-sm font-medium text-slate-900">Description</label>
                    <x-text-input name="description" type="textarea" />

                </div>
                <div>
                    <label for="experience_level" class="mb-2 block text-sm font-medium text-slate-900">Experience
                        Level</label>
                    <x-radio-group name="experience_level" :value="old('experience_level')" :all-option="false" :options="\App\Models\JobListing::$experienceLevels" />
                    {{-- <x-radio-group name="experience_level" :value="old('experience_level')" /> --}}

                </div>
                <div>
                    <label for="category" class="mb-2 block text-sm font-medium text-slate-900">Category</label>
                    <x-radio-group name="category" :value="old('category')" :all-option="false" :options="\App\Models\JobListing::$category" />
                    {{-- <x-radio-group name="category" :value="old('category')" /> --}}

                </div>

                <div class = "col-span-2">
                    <x-button class="w-full">Create Job</x-button>

                </div>

            </div>
        </form>
        {{-- <h1>Create Job</h1> --}}
    </x-card>
</x-layout>
