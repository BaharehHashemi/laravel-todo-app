@extends('layouts.app')

@section('title', 'ثبت‌نام')

@section('content')
    <div class="w-full max-w-md mx-auto mt-16 bg-purple-100 rounded-lg">
        <div class="py-4">
            <h1 class="text-3xl font-medium text-center">ساخت حساب کاربری</h1>
        </div>

        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-4 px-8 pb-8">
            @csrf
            <div>
                <label for="name" class="block mb-1 text-lg">نام</label>
                <input value="{{ old('name') }}" name="name" id="name" type="text"
                    class="w-full p-2 text-xl border-[3px] border-purple-600 border-solid focus:border-purple-700 focus:outline-none rounded">
                @error('name')
                    <p class="mt-1 text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block mb-1 text-lg">ایمیل</label>
                <input value="{{ old('email') }}" name="email" id="email" type="email"
                    class="w-full p-2 text-xl border-[3px] border-purple-600 border-solid focus:border-purple-700 focus:outline-none rounded">
                @error('email')
                    <p class="mt-1 text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block mb-1 text-lg">رمز عبور</label>
                <input name="password" id="password" type="password"
                    class="w-full p-2 text-xl border-[3px] border-purple-600 border-solid focus:border-purple-700 focus:outline-none rounded">
                @error('password')
                    <p class="mt-1 text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block mb-1 text-lg">تکرار رمز عبور</label>
                <input name="password_confirmation" id="password_confirmation" type="password"
                    class="w-full p-2 text-xl border-[3px] border-purple-600 border-solid focus:border-purple-700 focus:outline-none rounded">
            </div>

            <button type="submit" class="w-full py-2 text-lg text-white bg-purple-500 rounded hover:bg-purple-600">
                ثبت‌نام
            </button>

            <p class="text-center">
                قبلاً ثبت‌نام کردی؟
                <a href="{{ route('login') }}" class="text-purple-700 underline">وارد شو</a>
            </p>
        </form>
    </div>
@endsection
