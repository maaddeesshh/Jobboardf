<x-layout>
    <x-breadcrumbs class="mb-4" :links="['Jobs' => route('jobs.index'), $job->title => '#']" />
    <x-jobcard :job=$job>
        <p class="mb-4 text-sm text-slate-500">
            {!! nl2br(e($job->description)) !!}
        </p>


        @can('apply', $job)
            <x-link-button :href="route('jobs.application.create', ['id' => $job->id])">
                Apply
            </x-link-button>
        @else
            <div class="text-center text-sm font-medium text-slate-500">
                You already applied to this job
            </div>
        @endcan
    </x-jobcard>




    <x-card class="mb-4">
        <h2 class="mb-4 text-lg font-medium">
            More {{ $job->employer->company_name }} Jobs.
        </h2>
        @if ($otherJobs->isNotEmpty())
            <ul>
                @foreach ($otherJobs as $otherJob)
                    <li class="mb-4">
                        <div class="flex justify-between items-center">
                            <a href="{{ route('jobs.show', ['job' => $otherJob->id]) }}"
                                class="text-blue-600 hover:underline">
                                {{ $otherJob->title }}
                            </a>
                            <span class="text-slate-500 ml-2">
                                ${{ number_format($otherJob->salary) }}
                            </span>
                        </div>
                        <div class="text-xs text-slate-400 mt-1">
                            Posted {{ $otherJob->created_at->diffForHumans() }}
                        </div>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-slate-500">No other jobs from this employer.</p>
        @endif
    </x-card>
</x-layout>
