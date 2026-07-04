@extends('layouts.app')

@section('title', 'ToDo App')

@section('content')
    <div class="w-1/2 mx-auto mt-16 bg-purple-100 rounded-lg">
        <div class="flex items-center justify-between px-6 py-4">
            <h1 class="text-3xl font-medium">ToDo App - Tall Stack</h1>
            <a href="{{ route('todos.create') }}" class="px-4 py-2 text-white bg-purple-600 rounded-lg hover:bg-purple-700">
                + تسک جدید
            </a>
        </div>

        <div id="hr" class="w-full h-1 my-5 bg-purple-900 rounded-full"></div>

        <div>
            {{-- Search --}}
            <form method="GET" action="{{ route('todos.index') }}" class="flex justify-center py-2">
                <input type="hidden" name="status" value="{{ $statusFilter }}">
                <input type="text" name="search" value="{{ $search }}" placeholder="Search..."
                    class="w-1/2 p-1 px-2 text-xl border-[3px] border-pink-600 border-solid focus:border-pink-700 focus:outline-none">
            </form>

            {{-- Status filter --}}
            <div class="flex flex-wrap items-center justify-center gap-2 px-4 py-2">
                @php
                    $filters = [
                        '' => 'همه',
                        'todo' => 'برای انجام',
                        'doing' => 'در حال انجام',
                        'done' => 'انجام‌شده',
                        'overdue' => 'عقب‌افتاده',
                    ];
                @endphp
                @foreach ($filters as $value => $label)
                    <a href="{{ route('todos.index', ['status' => $value, 'search' => $search]) }}"
                        class="px-3 py-1 text-sm rounded-full border-2 transition
                            {{ $statusFilter === $value
                                ? ($value === 'overdue' ? 'bg-red-500 border-red-500 text-white' : 'bg-purple-600 border-purple-600 text-white')
                                : 'bg-white border-purple-300 text-purple-700 hover:bg-purple-50' }}">
                        {{ $label }}
                        @if ($value === 'overdue' && $overdueCount > 0)
                            <span class="inline-flex items-center justify-center w-5 h-5 ml-1 text-xs text-white bg-red-700 rounded-full">{{ $overdueCount }}</span>
                        @endif
                    </a>
                @endforeach
            </div>

            <div class="flex flex-col py-4">
                @forelse ($todos as $todo)
                    <div class="flex justify-between p-1 px-3 mx-4 my-2 bg-white rounded-lg {{ $todo->is_overdue ? 'ring-2 ring-red-400' : '' }}">
                        <div x-data="{ open: false }" class="flex items-center gap-4">
                            <div class="flex flex-col gap-1">
                                {{-- Status switcher --}}
                                <div class="flex gap-1">
                                    @foreach (['todo' => 'برای انجام', 'doing' => 'در حال انجام', 'done' => 'انجام‌شده'] as $value => $label)
                                        <form method="POST" action="{{ route('todos.status', $todo) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="{{ $value }}">
                                            <button type="submit"
                                                class="px-2 py-0.5 text-xs rounded-full border
                                                    {{ $todo->status === $value
                                                        ? ($value === 'done' ? 'bg-green-500 border-green-500 text-white' : ($value === 'doing' ? 'bg-yellow-500 border-yellow-500 text-white' : 'bg-gray-500 border-gray-500 text-white'))
                                                        : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50' }}">
                                                {{ $label }}
                                            </button>
                                        </form>
                                    @endforeach
                                </div>

                                <div>
                                    <h1 @click="open = !open" class="text-lg cursor-pointer select-none {{ $todo->status === 'done' ? 'line-through text-gray-400' : '' }}">
                                        {{ $todo->title }}
                                    </h1>

                                    @if ($todo->due_date)
                                        <p class="text-xs {{ $todo->is_overdue ? 'text-red-600 font-bold' : 'text-gray-500' }}">
                                            سررسید: {{ $todo->due_date->format('Y-m-d') }}
                                            @if ($todo->is_overdue)
                                                (عقب‌افتاده)
                                            @endif
                                        </p>
                                    @endif

                                    @if ($todo->file)
                                        <div class="flex items-center gap-2 mt-1">
                                            <a href="{{ $todo->file_url }}" target="_blank" class="text-sm text-blue-600 underline">
                                                📎 {{ $todo->file_original_name ?? 'دانلود فایل' }}
                                            </a>
                                            <form method="POST" action="{{ route('todos.file.destroy', $todo) }}" onsubmit="return confirm('حذف فایل ضمیمه؟');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs text-red-500">حذف فایل</button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <span x-show="open">{{ $todo->created_at }}</span>
                        </div>
                        <div class="flex flex-col items-end gap-1">
                            <a href="{{ route('todos.edit', $todo) }}" class="text-blue-500 cursor-pointer">Edit</a>
                            <form method="POST" action="{{ route('todos.destroy', $todo) }}" onsubmit="return confirm('حذف این تسک؟');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 cursor-pointer">Delete</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-gray-500">تسکی با این شرایط پیدا نشد.</p>
                @endforelse
            </div>

            {{ $todos->links() }}
        </div>
    </div>
@endsection
