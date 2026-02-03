@extends('layouts.app')

@section('content')
<div class="space-y-4">
    <div class="bg-white p-4 rounded shadow">
        <h1 class="text-lg font-medium">Users</h1>
        @if(session('status'))
            <div class="mt-2 text-green-600">{{ session('status') }}</div>
        @endif
    </div>

    <div class="bg-white p-4 rounded shadow">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-xs text-gray-600">
                    <th class="pb-2">#</th>
                    <th class="pb-2">Name</th>
                    <th class="pb-2">Email</th>
                    <th class="pb-2">Membership</th>
                    <th class="pb-2">Admin</th>
                    <th class="pb-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr class="border-t">
                        <td class="py-2">{{ $user->id }}</td>
                        <td class="py-2">{{ $user->name }}</td>
                        <td class="py-2">{{ $user->email }}</td>
                        <td class="py-2">{{ $user->membership }}</td>
                        <td class="py-2">{{ $user->is_admin ? 'Yes' : 'No' }}</td>
                        <td class="py-2">
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="text-blue-600">Edit</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">{{ $users->links() }}</div>
    </div>
</div>
@endsection