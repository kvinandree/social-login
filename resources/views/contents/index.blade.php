@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="bg-white p-4 rounded shadow flex items-center justify-between">
        <div>
            <h1 class="text-lg font-semibold">All Contents</h1>
            <p class="text-sm text-gray-500">Browse all articles and videos.</p>
        </div>

        <div class="flex items-center space-x-3">
            <a href="{{ route('contents.index') }}" class="px-2 py-1 border rounded {{ request('type') ? 'text-gray-600' : 'bg-gray-100' }}">All</a>
            <a href="{{ route('contents.index', ['type' => 'article']) }}" class="px-2 py-1 border rounded {{ request('type') === 'article' ? 'bg-gray-100' : '' }}">Articles</a>
            <a href="{{ route('contents.index', ['type' => 'video']) }}" class="px-2 py-1 border rounded {{ request('type') === 'video' ? 'bg-gray-100' : '' }}">Videos</a>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach ($contents as $content)
            @php
                $levels = ['Beginner' => 0, 'Advance' => 1, 'Royal' => 2];
                $allowed = ($levels[auth()->user()->membership] ?? -1) >= ($levels[$content->membership_access ?? 'Royal'] ?? 2);
            @endphp

            <article class="bg-white rounded-lg shadow overflow-hidden">
                @if($content->type === 'video')
                    @php
                        $query = parse_url($content->url, PHP_URL_QUERY);
                        parse_str($query ?? '', $params);
                        $vid = $params['v'] ?? null;
                    @endphp

                    @if($vid)
                        <img src="https://img.youtube.com/vi/{{ $vid }}/hqdefault.jpg" alt="thumb" class="w-full h-40 object-cover" />
                    @endif
                @endif

                <div class="p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <h3 class="text-sm font-semibold">{{ $content->title }}</h3>
                            @if($content->type === 'article')
                                <p class="text-xs text-gray-500 mt-1">{{ Str::limit($content->body ?? '', 100) }}</p>
                            @else
                                <p class="text-xs text-gray-500 mt-1">Video</p>
                            @endif
                        </div>

                        <div class="text-xs">
                            <span class="px-2 py-1 rounded text-xs font-medium {{ $content->membership_access === 'Beginner' ? 'bg-green-100 text-green-800' : ($content->membership_access === 'Advance' ? 'bg-yellow-100 text-yellow-800' : 'bg-purple-100 text-purple-800') }}">{{ $content->membership_access ?? 'Royal' }}</span>
                        </div>
                    </div>

                    <div class="mt-4 flex items-center justify-between">
                        <div class="text-xs text-gray-500">Type: {{ ucfirst($content->type) }}</div>
                        <div>
                            @if($allowed)
                                <a href="{{ route('content.show', $content->id) }}" class="px-3 py-1 bg-blue-600 text-white rounded">Open</a>
                            @else
                                <span class="px-3 py-1 bg-gray-200 text-gray-600 rounded">Locked</span>
                            @endif
                        </div>
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    <div class="mt-6">{{ $contents->links() }}</div>
</div>
@endsection