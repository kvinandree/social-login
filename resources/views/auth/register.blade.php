@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4">
    <div class="bg-white dark:bg-[#161615] p-6 rounded-lg shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)]">
        <h1 class="text-lg font-medium mb-4">Register</h1>

        @if ($errors->any())
            <div class="mb-4 text-sm text-[#F53003]">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm mb-1" for="name">Name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus class="w-full px-3 py-2 border border-[#e3e3e0] rounded-sm" />
            </div>

            <div>
                <label class="block text-sm mb-1" for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required class="w-full px-3 py-2 border border-[#e3e3e0] rounded-sm" />
            </div>

            <div>
                <label class="block text-sm mb-1" for="password">Password</label>
                <input id="password" name="password" type="password" required class="w-full px-3 py-2 border border-[#e3e3e0] rounded-sm" />
            </div>

            <div>
                <label class="block text-sm mb-1" for="password_confirmation">Confirm Password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required class="w-full px-3 py-2 border border-[#e3e3e0] rounded-sm" />
            </div>

            <div>
                <button type="submit" class="w-full px-4 py-2 bg-[#1b1b18] text-white rounded-sm">Register</button>
            </div>
        </form>

        <p class="mt-4 text-sm">Already have an account? <a href="{{ route('login') }}" class="underline text-[#f53003]">Log in</a></p>
    </div>
</div>
@endsection