{{-- <x-layout> <!-- layout component -->
    <h1>Jobs</h1>
    {{-- <div class="grid grid-cols-3 gap-4"> --}}
{{-- @foreach ($jobs as $job) --}}
{{-- < class="bg-white p-4 rounded-lg shadow-md"> --}}
{{-- <h2 class="text-lg font-bold">{{ $job->title }}</h2> --}}
{{-- <p class="text-sm text-gray-500">{{ $job->company }}</p> --}}
{{-- <x-card class="mb-4">
            <div class="mb-4 flex justify-between">
                <h2 class="text-lg font-medium">{{ $job->title }}</h2>
                <div class="text-slate-500">
                    ${{ number_format($job->salary) }}
                </div>
            </div>

            <div class="mb-4 flex items-center justify-between text-sm text-slate-500">
                <div class="flex space-x-4">
                    <div>Company Name</div>
                    <div>{{ $job->location }}</div>
                </div>
                <div class="flex space-x-1 text-xs">
                    <x-tag>
                        {{ Str::ucfirst($job->experience_level) }}
                    </x-tag>
                    <x-tag>{{ $job->category }}</x-tag>
                </div>
            </div>

            <p class="text-sm text-slate-500">
                {!! nl2br(e($job->description)) !!}
            </p>
            <div>
                <a href="{{ route('jobs.show', ['job' => $job->id]) }}">
                    Show
                </a>
            </div>
        </x-card>
    @endforeach
</x-layout> --}}



{{-- <x-layout>
    <x-breadcrumbs class="mb-4" :links="['Jobs' => route('jobs.index')]" />
    <x-card class="mb-4 text-sm">
        <form action="">
            <div class="mb-4 grid grid-cols-2 gap-4">
                <div>
                    <div class="mb-1 font-semibold">Search</div>
                    <x-text-input name="search" value="" placeholder="Search for any text" />
                </div>
                <div>
                    <div class="mb-1 font-semibold">Salary</div>

                    <div class="flex space-x-2">
                        <x-text-input name="min_salary" value="" placeholder="From" />
                        <x-text-input name="max_salary" value="" placeholder="To" />
                    </div>
                </div>
                <div>3</div>
                <div>4</div>
            </div>
            <button>Filter</button>
        </form>
    </x-card>
    @foreach ($jobs as $job)
        <x-jobcard class="mb-4" :job=$job>
            <div>
                <x-link-button :href="route('jobs.show', ['job' => $job->id])">
                    Show
                </x-link-button>
            </div>
        </x-jobcard>
    @endforeach
</x-layout> --}}




<x-layout>
    <x-breadcrumbs class="mb-4" :links="['Jobs' => route('jobs.index')]" />

    <x-card class="mb-4 text-sm">
        {{-- <form action="{{ route('jobs.index') }}" method="GET"> --}}
        <form id="filtering-form" action="{{ route('jobs.index') }}" method="GET">
            <div class="mb-4 grid grid-cols-2 gap-4">
                <div>
                    <div class="mb-1 font-semibold">Search</div>
                    <x-text-input name="search" value="{{ request('search') }}"
                        placeholder="Search jobs, descriptions, or company names" form-id="filtering-form" />
                </div>
                <div>
                    <div class="mb-1 font-semibold">Salary</div>

                    <div class="flex space-x-2">
                        <x-text-input name="min_salary" value="{{ request('min_salary') }}" placeholder="From"
                            form-id="filtering-form" />
                        <x-text-input name="max_salary" value="{{ request('max_salary') }}" placeholder="To"
                            form-id="filtering-form" />
                    </div>
                </div>
                <div>
                    <div class="mb-1 font-semibold">Experience_level</div>
                    <x-radio-group name="experience_level" :options="\App\Models\JobListing::$experienceLevels" />
                </div>
                <div>
                    <div class="mb-1 font-semibold">Category</div>
                    <x-radio-group name="category" :options="\App\Models\JobListing::$category" />

                </div>
                <div>4</div>
            </div>

            {{-- <button class="w-full">Filter</button> --}}
            <x-button class="w-full">Filter</x-button>
        </form>
    </x-card>

    @foreach ($jobs as $job)
        <x-jobcard class="mb-4" :$job>
            <div>
                <x-link-button :href="route('jobs.show', ['job' => $job->id])">
                    Show
                </x-link-button>
            </div>
        </x-jobcard>
    @endforeach
</x-layout>
