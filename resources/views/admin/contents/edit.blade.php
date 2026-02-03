@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto space-y-4">
    <div class="bg-white p-4 rounded shadow">
        <h1 class="text-lg font-medium">Edit Content</h1>
        <form method="POST" action="{{ route('admin.contents.update', $content->id) }}">
            @csrf
            @method('PUT')

            <div class="mt-3">
                <label class="block text-sm">Title</label>
                <input type="text" name="title" value="{{ old('title', $content->title) }}" class="w-full border rounded px-2 py-1" required />
            </div>

            <div class="mt-3">
                <label class="block text-sm">Membership Access</label>
                <select name="membership_access" class="border rounded px-2 py-1">
                    <option value="Beginner" {{ ($content->membership_access ?? '') === 'Beginner' ? 'selected' : '' }}>Beginner</option>
                    <option value="Advance" {{ ($content->membership_access ?? '') === 'Advance' ? 'selected' : '' }}>Advance</option>
                    <option value="Royal" {{ ($content->membership_access ?? '') === 'Royal' ? 'selected' : '' }}>Royal</option>
                </select>
            </div>

            <div class="mt-4">
                <button type="submit" class="px-3 py-1 bg-blue-600 text-white rounded">Save</button>
                <a href="{{ route('admin.contents.index') }}" class="ml-3 text-sm text-gray-600">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection