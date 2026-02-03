@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="bg-white dark:bg-[#161615] p-6 rounded-lg shadow">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-lg font-medium">Dashboard</h1>
                <p class="text-sm text-gray-600">Welcome back, <strong>{{ auth()->user()->name }}</strong></p>
                <p class="text-sm mt-1">Membership: <span class="font-semibold">{{ auth()->user()->membership }}</span></p>
            </div>
            <div class="flex items-center space-x-3">
                @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 border rounded">Admin</a>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-3 py-2 bg-red-600 text-white rounded">Logout</button>
                </form>
            </div>
        </div>

        <div class="mt-4">
            <form method="POST" action="{{ route('membership.update') }}" class="flex items-center space-x-3">
                @csrf
                <label for="membership" class="text-sm">Change membership:</label>
                <select name="membership" id="membership" class="border rounded px-2 py-1">
                    <option value="Beginner" {{ auth()->user()->membership === 'Beginner' ? 'selected' : '' }}>Beginner</option>
                    <option value="Advance" {{ auth()->user()->membership === 'Advance' ? 'selected' : '' }}>Advance</option>
                    <option value="Royal" {{ auth()->user()->membership === 'Royal' ? 'selected' : '' }}>Royal</option>
                </select>
                <button type="submit" class="px-3 py-1 bg-blue-600 text-white rounded">Update</button>
            </form>
        </div>
    </div>

    <!-- Articles Carousel -->
    <section>
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold">Articles</h2>
            <div class="flex items-center gap-3">
                <p class="text-sm text-gray-500">Showing {{ $articles->count() }} articles</p>
                <a href="{{ route('contents.index', ['type' => 'article']) }}" class="text-sm text-blue-600">View all</a>
            </div>
        </div>

        <div class="overflow-x-auto -mx-4 px-4">
            <div class="flex space-x-4">
                @foreach ($articles as $index => $article)
                    @php
                        $levels = ['Beginner' => 0, 'Advance' => 1, 'Royal' => 2];
                        $allowed = ($levels[auth()->user()->membership] ?? -1) >= ($levels[$article->membership_access ?? 'Royal'] ?? 2);
                    @endphp

                    <article class="w-72 flex-shrink-0 bg-white dark:bg-[#161615] rounded-lg shadow hover:shadow-md transition overflow-hidden">
                        <div class="p-4">
                            <h3 class="text-sm font-semibold">{{ $article->title }}</h3>
                            <p class="text-xs text-gray-500 mt-2">{{ Str::limit($article->body ?? '', 120) }}</p>

                            <div class="mt-4 flex items-center justify-between">
                                <div class="text-xs text-gray-500">#{{ $index + 1 }}</div>
                                <div>
                                    @if($allowed)
                                        <a href="{{ route('content.show', $article->id) }}" class="px-3 py-1 bg-blue-600 text-white rounded">Read</a>
                                    @else
                                        <span class="px-3 py-1 bg-gray-200 text-gray-600 rounded">Locked</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Videos Carousel -->
    <section class="mt-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold">Videos</h2>
            <div class="flex items-center gap-3">
                <p class="text-sm text-gray-500">Showing {{ $videos->count() }} videos</p>
                <a href="{{ route('contents.index', ['type' => 'video']) }}" class="text-sm text-blue-600">View all</a>
            </div>
        </div>

        <div class="overflow-x-auto -mx-4 px-4">
            <div class="flex space-x-4">
                @foreach ($videos as $index => $video)
                    @php
                        $levels = ['Beginner' => 0, 'Advance' => 1, 'Royal' => 2];
                        $allowed = ($levels[auth()->user()->membership] ?? -1) >= ($levels[$video->membership_access ?? 'Royal'] ?? 2);
                        $query = parse_url($video->url, PHP_URL_QUERY);
                        parse_str($query ?? '', $params);
                        $vid = $params['v'] ?? null;
                    @endphp

                    <article class="w-72 flex-shrink-0 bg-white dark:bg-[#161615] rounded-lg shadow hover:shadow-md transition overflow-hidden">
                        @if($vid)
                            <div class="relative">
                                <img src="https://img.youtube.com/vi/{{ $vid }}/hqdefault.jpg" alt="thumb" class="w-full h-40 object-cover" />
                                @if(! $allowed)
                                    <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
                                        <span class="text-white bg-gray-800/70 px-3 py-1 rounded">Locked</span>
                                    </div>
                                @endif
                            </div>
                        @endif

                        <div class="p-4">
                            <div class="flex items-start justify-between">
                                <div>
                                    <h3 class="text-sm font-semibold">{{ $video->title }}</h3>
                                    <p class="text-xs text-gray-500 mt-1">#{{ $index + 1 }}</p>
                                </div>

                                <div class="text-xs">
                                    <span class="px-2 py-1 rounded text-xs font-medium {{ $video->membership_access === 'Beginner' ? 'bg-green-100 text-green-800' : ($video->membership_access === 'Advance' ? 'bg-yellow-100 text-yellow-800' : 'bg-purple-100 text-purple-800') }}">{{ $video->membership_access ?? 'Royal' }}</span>
                                </div>
                            </div>

                            <div class="mt-4 flex items-center justify-between">
                                <div class="text-xs text-gray-500">Duration unknown</div>
                                <div>
                                    @if($allowed)
                                        <a href="{{ route('content.show', $video->id) }}" class="px-3 py-1 bg-blue-600 text-white rounded">Watch</a>
                                    @else
                                        <span class="px-3 py-1 bg-gray-200 text-gray-600 rounded">Locked</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</div>
@endsection