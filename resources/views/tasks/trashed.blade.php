@extends('layouts.app')
@section('title', 'Trash')

@section('content')
<div class="space-y-5">

    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Trash</h1>
            <p class="text-gray-500 text-sm">{{ $tasks->total() }} deleted task(s)</p>
        </div>
        <a href="{{ route('tasks.index') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm hover:bg-indigo-700 transition">
            ← Back to Tasks
        </a>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3">
        {{ session('success') }}
    </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        @if($tasks->isEmpty())
        <div class="text-center py-16">
            <p class="text-4xl mb-3"></p>
            <p class="text-gray-500 font-medium">Trash is empty</p>
            <p class="text-gray-400 text-sm mt-1">No deleted tasks found</p>
        </div>
        @else
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Task</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Priority</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Deleted At</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($tasks as $task)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <p class="text-sm font-medium text-gray-500 line-through">{{ $task->title }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">{{ Str::limit($task->description, 50) }}</p>
                        </td>
                        <td class="px-6 py-4">
                            @php $pColors = ['low' => 'bg-green-100 text-green-700', 'medium' => 'bg-yellow-100 text-yellow-700', 'high' => 'bg-red-100 text-red-700']; @endphp
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $pColors[$task->priority->value] ?? '' }}">{{ $task->priority->label() }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @php $sColors = ['pending' => 'bg-gray-100 text-gray-600', 'in_progress' => 'bg-blue-100 text-blue-700', 'completed' => 'bg-green-100 text-green-700']; @endphp
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $sColors[$task->status->value] ?? '' }}">{{ $task->status->label() }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ $task->deleted_at->format('M d, Y h:i A') }}
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end items-center space-x-2">
                                <!-- Restore -->
                                <form method="POST" action="{{ route('tasks.restore', $task->id) }}">
                                    @csrf
                                    <button class="px-3 py-1.5 bg-green-50 border border-green-200 text-green-700 rounded-lg text-xs font-medium hover:bg-green-100 transition">
                                        ↩ Restore
                                    </button>
                                </form>
                                <!-- Force Delete -->
                                <form method="POST" action="{{ route('tasks.force-delete', $task->id) }}" onsubmit="return confirm('Permanently delete this task? This cannot be undone!')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="px-3 py-1.5 bg-red-50 border border-red-200 text-red-700 rounded-lg text-xs font-medium hover:bg-red-100 transition">
                                        🗑 Delete Forever
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $tasks->links() }}
        </div>
        @endif
    </div>
</div>
@endsection