@extends('layouts.portal')

@section('title', 'Task Management | CYM CRM')
@section('heading', 'Task Management')

@section('content')
<form method="POST" action="{{ route('admin.tasks.store') }}" class="card-legal grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 text-sm">
    @csrf
    <input type="text" name="title" placeholder="Task Title *" required class="input-legal">
    <select name="case_id" class="input-legal">
        <option value="">Related Case</option>
        @foreach($cases as $cs)<option value="{{ $cs->id }}">{{ $cs->case_id }}</option>@endforeach
    </select>
    <select name="assigned_to" class="input-legal">
        <option value="">Assign To</option>
        @foreach($staff as $u)<option value="{{ $u->id }}">{{ $u->name }}</option>@endforeach
    </select>
    <select name="priority" class="input-legal">
        @foreach(['low','medium','high','urgent'] as $p)<option value="{{ $p }}">{{ $p }}</option>@endforeach
    </select>
    <input type="date" name="due_date" class="input-legal">
    <button type="submit" class="btn-gold w-fit">Create Task</button>
</form>

<div class="card-legal overflow-x-auto">
    <table class="w-full min-w-[660px] text-sm text-left">
        <thead class="border-b border-slate-200 text-slate-500">
            <tr><th class="py-2">Task</th><th>Case</th><th>Assignee</th><th>Priority</th><th>Due</th><th>Status</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($tasks as $task)
                <tr>
                    <td class="py-2 font-semibold">{{ $task->title }}</td>
                    <td>{{ $task->legalCase?->case_id ?? '-' }}</td>
                    <td>{{ $task->assignedUser?->name ?? '-' }}</td>
                    <td>{{ strtoupper($task->priority) }}</td>
                    <td>{{ $task->due_date?->format('d M Y') ?? '-' }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.tasks.update', $task) }}" class="flex gap-1">
                            @csrf @method('PATCH')
                            <select name="status" class="rounded border border-slate-300 px-2 py-1">
                                @foreach(['pending','in_progress','completed'] as $st)<option value="{{ $st }}" {{ $task->status === $st ? 'selected' : '' }}>{{ $st }}</option>@endforeach
                            </select>
                            <button type="submit" class="btn-navy !py-1 !px-2 !text-xs">Save</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
