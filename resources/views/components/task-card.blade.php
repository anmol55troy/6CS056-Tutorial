@props(['task'])

@php
    $statusClasses = [
        'pending' => 'bg-yellow-100 text-yellow-800',
        'in_progress' => 'bg-blue-100 text-blue-800',
        'completed' => 'bg-green-100 text-green-800',
    ];
@endphp

{{-- Keep this markup in step with renderTaskCards() in public/js/tasks.js --}}
<div class="task-card flex h-full flex-col rounded-lg border border-gray-200 bg-white p-4 shadow-sm transition hover:shadow-md">
    <h3 class="mb-2 text-lg font-semibold wrap-break-word text-gray-900">
        {{ $task->title }}
    </h3>

    <p class="mb-4 line-clamp-3 flex-1 text-sm leading-relaxed wrap-break-word text-gray-600">
        {{ $task->description }}
    </p>

    <div class="mb-4 flex items-center justify-between gap-2">
        <span class="rounded-full px-3 py-1 text-xs font-medium {{ $statusClasses[$task->status] ?? 'bg-gray-100 text-gray-800' }}">
            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
        </span>

        <span class="text-sm text-gray-500">
            Due: <span class="font-medium text-gray-700">{{ $task->due_date?->format('M d, Y') ?? 'Not set' }}</span>
        </span>
    </div>

    <div class="flex flex-wrap gap-2 border-t border-gray-100 pt-4">
        <a href="{{ route('tasks.show', $task) }}"
            class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm hover:bg-gray-100">
            View
        </a>

        <a href="{{ route('tasks.edit', $task) }}"
            class="rounded-md bg-blue-600 px-3 py-2 text-sm text-white hover:bg-blue-700">
            Edit
        </a>

        <button type="button"
            class="ml-auto cursor-pointer rounded-md bg-red-50 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-100"
            data-id="{{ $task->id }}"
            onclick="openDeleteConfirmation(this)">
            Delete
        </button>
    </div>
</div>
