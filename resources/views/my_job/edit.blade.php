<x-layout>
    <x-breadcrumbs :links="['My Jobs' => route('my-job.index'), 'Edit Job' => '#']" class="mb-4" />

    <x-card class="mb-8">
        <form action="{{ route('my-job.update', $job) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4 grid grid-cols-2 gap-4">
                <div>
                    <label for="title" :required="true">Title</label>

                    <x-text-input name="title" :value="$job->title" />
                    @error('title')
                        <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label for="location" :required="true">Location</label>
                    <x-text-input name="location" :value="$job->location" />
                    @error('location')
                        <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-span-2">
                    <label for="salary" :required="true">Salary</label>
                    <x-text-input name="salary" type="number" :value="$job->salary" />
                    @error('salary')
                        <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-span-2">
                    <label for="description" :required="true">Description</label>
                    <x-text-input name="description" type="textarea" :value="$job->description" />
                    @error('description')
                        <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label for="experience" :required="true">Experience</label>
                    <x-radio-group name="experience_level" :value="$job->experience_level" :all-option="false" :options="array_combine(
                        array_map('ucfirst', \App\Models\JobListing::$experienceLevels),
                        \App\Models\JobListing::$experienceLevels,
                    )" />
                    @error('experience_level')
                        <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label for="category" :required="true">Category</label>
                    <x-radio-group name="category" :all-option="false" :value="$job->category" :options="\App\Models\JobListing::$category" />
                    @error('category')
                        <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-span-2">
                    <x-button class="w-full">Edit Job</x-button>
                </div>
            </div>
        </form>
    </x-card>
</x-layout>
