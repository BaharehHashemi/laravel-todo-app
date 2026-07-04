@extends('layouts.app')

@section('title', 'تسک جدید')

@section('content')
    <div class="w-full max-w-md mx-auto mt-16 bg-purple-100 rounded-lg">
        <div class="py-4">
            <h1 class="text-3xl font-medium text-center">تسک جدید</h1>
        </div>

        <form method="POST" action="{{ route('todos.store') }}" enctype="multipart/form-data" class="flex flex-col gap-4 px-8 pb-8">
            @csrf

            <div>
                <label for="title" class="block mb-1 text-lg">عنوان</label>
                <input value="{{ old('title') }}" name="title" id="title" type="text"
                    class="w-full p-2 text-xl border-[3px] border-purple-600 border-solid focus:border-purple-700 focus:outline-none rounded">
                @error('title')
                    <p class="mt-1 text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="due_date" class="block mb-1 text-lg">تاریخ سررسید (اختیاری)</label>
                <input value="{{ old('due_date') }}" name="due_date" id="due_date" type="date"
                    class="w-full p-2 text-lg border-[3px] border-purple-600 border-solid focus:border-purple-700 focus:outline-none rounded">
                @error('due_date')
                    <p class="mt-1 text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="file" class="block mb-1 text-lg">فایل ضمیمه (اختیاری)</label>
                <input name="file" id="file" type="file" class="w-full text-sm">
                @error('file')
                    <p class="mt-1 text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full py-2 text-lg text-white bg-purple-500 rounded hover:bg-purple-600">
                ثبت تسک
            </button>

            <a href="{{ route('todos.index') }}" class="text-center text-purple-700 underline">انصراف</a>
        </form>
    </div>
@endsection
