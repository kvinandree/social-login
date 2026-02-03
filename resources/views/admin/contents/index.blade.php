@extends('layouts.app')

@section('content')
<div class="space-y-4">
    <div class="bg-white p-4 rounded shadow">
        <h1 class="text-lg font-medium">Contents</h1>
        @if(session('status'))
            <div class="mt-2 text-green-600">{{ session('status') }}</div>
        @endif
    </div>

    <div class="bg-white p-4 rounded shadow">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold">All Contents</h2>
            </div>
            <div>
                <a href="{{ route('admin.contents.create') }}" class="px-3 py-1 bg-green-600 text-white rounded">Create Content</a>
            </div>
        </div>

        <table class="w-full text-sm mt-4">
            <thead>
                <tr class="text-left text-xs text-gray-600">
                    <th class="pb-2">#</th>
                    <th class="pb-2">Type</th>
                    <th class="pb-2">Title</th>
                    <th class="pb-2">Access</th>
                    <th class="pb-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($contents as $content)
                    <tr class="border-t">
                        <td class="py-2">{{ $content->id }}</td>
                        <td class="py-2">{{ $content->type }}</td>
                        <td class="py-2">{{ $content->title }}</td>
                        <td class="py-2">{{ $content->membership_access }}</td>
                        <td class="py-2">
                            <a href="{{ route('admin.contents.edit', $content->id) }}" class="text-blue-600 mr-3">Edit</a>

                            <form method="POST" action="{{ route('admin.contents.destroy', $content->id) }}" class="inline-block" onsubmit="return confirm('Delete this content?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">{{ $contents->links() }}</div>
    </div>
</div>
@endsection