@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded shadow">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-semibold">Admin Dashboard</h1>
                <p class="text-sm text-gray-600">Quick site overview and links to management tools.</p>
            </div>
        </div>

        <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="p-4 border rounded">
                <div class="text-xs text-gray-500">Total Content</div>
                <div class="text-2xl font-bold">{{ $totalContents }}</div>
            </div>

            <div class="p-4 border rounded">
                <div class="text-xs text-gray-500">Articles</div>
                <div class="text-2xl font-bold">{{ $articles }}</div>
            </div>

            <div class="p-4 border rounded">
                <div class="text-xs text-gray-500">Videos</div>
                <div class="text-2xl font-bold">{{ $videos }}</div>
            </div>
        </div>

        <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="p-4 border rounded">
                <h3 class="font-medium">Content by Access Level</h3>
                <ul class="mt-2 text-sm text-gray-600">
                    <li>Beginner: {{ $accessCounts['Beginner'] ?? 0 }}</li>
                    <li>Advance: {{ $accessCounts['Advance'] ?? 0 }}</li>
                    <li>Royal: {{ $accessCounts['Royal'] ?? 0 }}</li>
                </ul>
            </div>

            <div class="p-4 border rounded">
                <h3 class="font-medium">Users</h3>
                <ul class="mt-2 text-sm text-gray-600">
                    <li>Admins: {{ $adminCount }}</li>
                    <li>Beginner: {{ $usersByMembership['Beginner'] ?? 0 }}</li>
                    <li>Advance: {{ $usersByMembership['Advance'] ?? 0 }}</li>
                    <li>Royal: {{ $usersByMembership['Royal'] ?? 0 }}</li>
                </ul>
            </div>
        </div>

        <div class="mt-6 flex space-x-3">
            <a href="{{ route('admin.contents.index') }}" class="px-3 py-2 bg-blue-600 text-white rounded">Manage Contents</a>
            <a href="{{ route('admin.users.index') }}" class="px-3 py-2 border rounded">Manage Users</a>
        </div>
    </div>
</div>
@endsection