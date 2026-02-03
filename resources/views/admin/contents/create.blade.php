@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto space-y-4">
    <div class="bg-white p-4 rounded shadow">
        <h1 class="text-lg font-medium">Create Content</h1>
        <form method="POST" action="{{ route('admin.contents.store') }}">
            @csrf

            <div class="mt-3">
                <label class="block text-sm">Title</label>
                <input type="text" name="title" value="{{ old('title') }}" class="w-full border rounded px-2 py-1" required />
            </div>

            <div class="mt-3">
                <label class="block text-sm">Type</label>
                <select name="type" class="border rounded px-2 py-1">
                    <option value="article" {{ old('type') === 'article' ? 'selected' : '' }}>Article</option>
                    <option value="video" {{ old('type') === 'video' ? 'selected' : '' }}>Video</option>
                </select>
            </div>

            <div class="mt-3">
                <label class="block text-sm">Body</label>
                <textarea name="body" class="w-full border rounded px-2 py-1" rows="6">{{ old('body') }}</textarea>
            </div>

            <div class="mt-3">
                <label class="block text-sm">URL (for videos)</label>
                <input type="url" name="url" value="{{ old('url') }}" class="w-full border rounded px-2 py-1" />
            </div>

            <div class="mt-3">
                <label class="block text-sm">Membership Access</label>
                <select name="membership_access" class="border rounded px-2 py-1">
                    <option value="Beginner">Beginner</option>
                    <option value="Advance">Advance</option>
                    <option value="Royal">Royal</option>
                </select>
            </div>

            <div class="mt-4">
                <button type="submit" class="px-3 py-1 bg-blue-600 text-white rounded">Create</button>
                <a href="{{ route('admin.contents.index') }}" class="ml-3 text-sm text-gray-600">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection