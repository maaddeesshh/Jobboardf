<x-layout>
    <x-bread-crumbs class="mb-4" :links="[
        'Jobs' => route('jobs.index'),
        $job->title => route('jobs.show', ['job' => $job->id]),
        'Apply' => '#',
    ]" />

    <x-jobcard :$job />

    <x-card>
        <h2 class="mb-4 text-lg font-medium">
            Your Job Application
        </h2>

        <form action="{{ route('jobs.application.store', ['id' => $job->id]) }}" method="POST"
            enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label for="expected_salary" class="mb-2 block text-sm font-medium text-slate-900">Expected Salary <span
                        class="text-red-500">*</span></label>
                <x-text-input type="number" name="expected_salary" />
            </div>


            <div class="mb-4">
                <label class="mb-2 block text-sm font-medium text-slate-900">Upload CV <span
                        class="text-red-500">*</span></label>
                <x-text-input type="file" name="cv" />
            </div>

            <x-button class="w-full">Apply</x-button>
        </form>
    </x-card>
</x-layout>
