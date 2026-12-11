<x-layouts.app title="All Tasks">

    <x-page-header
        title="All Tasks"
        description="Manage and track your tasks">
        <a href="{{ route('tasks.create') }}">
            + Create Task
        </a>
    </x-page-header>

    @if(session('success'))
    <x-alert>
        {{ session('success') }}
    </x-alert>
    @endif

    <div>
        <x-searchbar id="task-search" />
        <div id="tasks-grid" class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
            @forelse($tasks as $task)
            <x-task-card :task="$task" />
            @empty
            <div class="col-span-full rounded-lg border border-gray-200 bg-white p-8 text-center">
                <h3 class="text-lg font-semibold text-gray-800">No tasks found</h3>
                <p class="mt-2 text-sm text-gray-500">Create your first task to get started.</p>
            </div>
            @endforelse
        </div>
        <x-modal id="task-modal" />
    </div>
    @push("scripts")
    <script src="{{ asset('js/tasks.js') }}"></script>
    @endpush
</x-layouts.app>