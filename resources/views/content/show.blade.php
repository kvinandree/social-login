@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="bg-white dark:bg-[#161615] p-6 rounded-lg shadow">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold">{{ $content->title }}</h1>
                <p class="text-sm text-gray-500 mt-1">Type: <span class="font-medium">{{ ucfirst($content->type) }}</span></p>
            </div>
            <div>
                <span class="text-xs px-2 py-1 rounded {{ ($content->membership_access ?? 'Royal') === 'Beginner' ? 'bg-green-100 text-green-800' : (($content->membership_access ?? 'Royal') === 'Advance' ? 'bg-yellow-100 text-yellow-800' : 'bg-purple-100 text-purple-800') }}">{{ $content->membership_access ?? 'Royal' }}</span>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-[#161615] p-6 rounded-lg shadow">
        @if ($content->type === 'article')
            <div class="prose max-w-none">
                {!! nl2br(e($content->body)) !!}
            </div>
        @else
            @php
                $query = parse_url($content->url, PHP_URL_QUERY);
                parse_str($query ?? '', $params);
                $vid = $params['v'] ?? null;
            @endphp

            @if ($vid)
                <div class="w-full rounded overflow-hidden shadow">
                    <iframe class="w-full h-[420px] sm:h-[500px]" src="https://www.youtube.com/embed/{{ $vid }}" title="Video player" frameborder="0" allowfullscreen></iframe>
                </div>
            @else
                <a href="{{ $content->url }}" target="_blank" class="text-blue-600">Open video</a>
            @endif
        @endif
    </div>

    <div class="flex items-center justify-between">
        <a href="{{ route('dashboard') }}" class="text-sm text-gray-600">&larr; Back to Dashboard</a>
        <div class="text-sm text-gray-500">Membership required: <span class="font-medium">{{ $content->membership_access ?? 'Royal' }}</span></div>
    </div>
</div>
@endsection