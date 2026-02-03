@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto space-y-4">
    <div class="bg-white p-4 rounded shadow">
        <h1 class="text-lg font-medium">Edit User</h1>
        <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
            @csrf
            @method('PUT')

            <div class="mt-3">
                <label class="block text-sm">Name</label>
                <input type="text" name="name" value="{{ $user->name }}" class="w-full border rounded px-2 py-1" disabled />
            </div>

            <div class="mt-3">
                <label class="block text-sm">Membership</label>
                <select name="membership" class="border rounded px-2 py-1">
                    <option value="Beginner" {{ $user->membership === 'Beginner' ? 'selected' : '' }}>Beginner</option>
                    <option value="Advance" {{ $user->membership === 'Advance' ? 'selected' : '' }}>Advance</option>
                    <option value="Royal" {{ $user->membership === 'Royal' ? 'selected' : '' }}>Royal</option>
                </select>
            </div>

            <div class="mt-3">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="is_admin" value="1" {{ $user->is_admin ? 'checked' : '' }} />
                    <span class="ml-2 text-sm">Is Admin</span>
                </label>
            </div>

            <div class="mt-4">
                <button type="submit" class="px-3 py-1 bg-blue-600 text-white rounded">Save</button>
                <a href="{{ route('admin.users.index') }}" class="ml-3 text-sm text-gray-600">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection