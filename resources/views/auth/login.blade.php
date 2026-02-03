@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4">
    <div class="bg-white dark:bg-[#161615] p-6 rounded-lg shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)]">
        <h1 class="text-lg font-medium mb-4">Log in</h1>

        @if ($errors->any())
            <div class="mb-4 text-sm text-[#F53003]">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm mb-1" for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="w-full px-3 py-2 border border-[#e3e3e0] rounded-sm" />
            </div>

            <div>
                <label class="block text-sm mb-1" for="password">Password</label>
                <input id="password" name="password" type="password" required class="w-full px-3 py-2 border border-[#e3e3e0] rounded-sm" />
            </div>

            <div class="flex items-center justify-between">
                <label class="inline-flex items-center text-sm">
                    <input type="checkbox" name="remember" class="mr-2" /> Remember me
                </label>

                <a href="#" class="text-sm underline text-[#f53003]">Forgot password?</a>
            </div>

            <div>
                <button type="submit" class="w-full px-4 py-2 bg-[#1b1b18] text-white rounded-sm">Log in</button>
            </div>
        </form>

        <div class="mt-4">
            <div class="flex items-center gap-2 mb-3">
                <span class="flex-1 h-px bg-[#e3e3e0]"></span>
                <span class="text-sm text-[#706f6c] px-2">or continue with</span>
                <span class="flex-1 h-px bg-[#e3e3e0]"></span>
            </div>
            <div class="grid grid-cols-3 gap-2">
                <a href="{{ route('social.redirect', 'github') }}" class="inline-flex items-center justify-center px-3 py-2 border rounded-sm bg-white">
                    Continue with GitHub
                </a>
                <a href="{{ route('social.redirect', 'google') }}" class="inline-flex items-center justify-center px-3 py-2 border rounded-sm bg-white">
                    Continue with Google
                </a>
                <a href="{{ route('social.redirect', 'facebook') }}" class="inline-flex items-center justify-center px-3 py-2 border rounded-sm bg-white">
                    Continue with Facebook
                </a>
            </div>
        </div>

        <p class="mt-4 text-sm">Don’t have an account? <a href="{{ route('register') }}" class="underline text-[#f53003]">Register</a></p>
    </div>
</div>
@endsection