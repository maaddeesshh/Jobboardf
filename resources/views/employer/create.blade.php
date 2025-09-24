<x-layout>
    <x-card>
        <h1>Create Employer</h1>
        <form action="{{ route('employer.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="company_name" class="mb-2 block text-sm font-medium text-slate-900">Company Name</label>
                <x-text-input name="company_name" />
            </div>
            <x-button class="w-full">Create</x-button>
        </form>
    </x-card>
</x-layout>
