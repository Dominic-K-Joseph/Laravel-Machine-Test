@extends('layouts.app')
@section('title', $task->title)

@section('content')
<div class="max-w-3xl mx-auto space-y-5">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <a href="{{ route('tasks.index') }}" class="text-gray-400 hover:text-gray-600">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="text-2xl font-bold text-gray-900">Task Details</h1>
        </div>
        <div class="flex items-center space-x-2">
            @can('update', $task)
            <a href="{{ route('tasks.edit', $task) }}"
               class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg text-sm hover:bg-gray-50 transition">
                Edit
            </a>
            @endcan
            @can('delete', $task)
            <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                  onsubmit="return confirm('Delete this task permanently?')">
                @csrf @method('DELETE')
                <button class="px-4 py-2 bg-red-50 border border-red-200 text-red-600 rounded-lg text-sm hover:bg-red-100 transition">
                    Delete
                </button>
            </form>
            @endcan
        </div>
    </div>

    <!-- Main Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-5">

        <!-- Title & Badges -->
        <div>
            <div class="flex flex-wrap items-start gap-2 mb-2">
                @php
                    $pColors = ['low' => 'bg-green-100 text-green-700', 'medium' => 'bg-yellow-100 text-yellow-700', 'high' => 'bg-red-100 text-red-700'];
                    $sColors = ['pending' => 'bg-gray-100 text-gray-600', 'in_progress' => 'bg-blue-100 text-blue-700', 'completed' => 'bg-green-100 text-green-700'];
                @endphp
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $pColors[$task->priority->value] ?? '' }}">
                    {{ $task->priority->label() }} Priority
                </span>
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $sColors[$task->status->value] ?? '' }}">
                    {{ $task->status->label() }}
                </span>
            </div>
            <h2 class="text-xl font-bold text-gray-900">{{ $task->title }}</h2>
        </div>

        @if($task->description)
        <div>
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-1">Description</p>
            <p class="text-gray-700 text-sm leading-relaxed">{{ $task->description }}</p>
        </div>
        @endif

        <!-- Meta Info Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 pt-2 border-t border-gray-50">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Assigned To</p>
                <p class="text-sm text-gray-800 font-medium">{{ $task->assignee?->name ?? 'Unassigned' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Created By</p>
                <p class="text-sm text-gray-800 font-medium">{{ $task->creator?->name ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Due Date</p>
                <p class="text-sm font-medium {{ $task->due_date?->isPast() && $task->status->value !== 'completed' ? 'text-red-600' : 'text-gray-800' }}">
                    {{ $task->due_date?->format('M d, Y') ?? 'No due date' }}
                </p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Created</p>
                <p class="text-sm text-gray-800">{{ $task->created_at->format('M d, Y') }}</p>
            </div>
        </div>
    </div>

    <!-- AI Summary Card -->
    <div class="bg-gradient-to-br from-purple-50 to-indigo-50 rounded-xl border border-purple-100 p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center space-x-2">
                <div class="bg-purple-600 rounded-lg p-1.5">
                    <svg class="h-4 w-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M11 3a1 1 0 10-2 0v1a1 1 0 102 0V3zM6.293 6.707a1 1 0 010-1.414l-.707-.707a1 1 0 00-1.414 1.414l.707.707a1 1 0 001.414 0z"/>
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <h3 class="font-semibold text-gray-900">AI Analysis</h3>
            </div>
            @can('generateAI', $task)
            <form method="POST" action="{{ route('tasks.generate-ai', $task) }}">
                @csrf
                <button type="submit"
                    class="inline-flex items-center px-3 py-1.5 bg-purple-600 text-white text-xs font-medium rounded-lg hover:bg-purple-700 transition">
                    <svg class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    {{ $task->ai_summary ? 'Regenerate' : 'Generate AI Summary' }}
                </button>
            </form>
            @endcan
        </div>

        @if($task->ai_summary)
        <div class="space-y-3">
            <div class="bg-white rounded-lg p-4 border border-purple-100">
                <p class="text-xs font-semibold text-purple-500 uppercase tracking-wide mb-1">AI Summary</p>
                <p class="text-sm text-gray-700 leading-relaxed">{{ $task->ai_summary }}</p>
            </div>
            @if($task->ai_priority)
            <div class="bg-white rounded-lg px-4 py-3 border border-purple-100 inline-flex items-center space-x-2">
                <p class="text-xs font-semibold text-purple-500 uppercase tracking-wide">AI Suggested Priority:</p>
                <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $pColors[$task->ai_priority->value] ?? '' }}">
                    {{ $task->ai_priority->label() }}
                </span>
            </div>
            @endif
        </div>
        @else
        <div class="text-center py-6">
            <svg class="h-10 w-10 text-purple-300 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
            </svg>
            <p class="text-sm text-purple-700 font-medium">No AI analysis yet</p>
            <p class="text-xs text-purple-500 mt-1">Click "Generate AI Summary" to analyse this task</p>
        </div>
        @endif
    </div>

</div>
@endsection