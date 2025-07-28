@extends('app')

@section('content')

<div class="max-w-7xl mx-auto p-6">

    <div class="mb-6 flex justify-end">
        <a href="{{ route('user.create') }}">
            <button class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition">
                Add User
            </button>
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-300 rounded-lg overflow-hidden">
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="py-3 px-5 text-left">Id</th>
                    <th class="py-3 px-5 text-left">Name</th>
                    <th class="py-3 px-5 text-left">Email</th>
                    <th class="py-3 px-5 text-left">Detail</th>
                    <th class="py-3 px-5 text-left">Edit</th>
                    <th class="py-3 px-5 text-left">Delete</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                <tr class="border-t border-gray-200 hover:bg-gray-50">
                    <td class="py-3 px-5">{{ $user->id }}</td>
                    <td class="py-3 px-5">{{ $user->name }}</td>
                    <td class="py-3 px-5">{{ $user->email }}</td>
                    <td class="py-3 px-5">
                        <a href="{{ route('user.show', $user->id) }}" class="text-blue-600 hover:underline">
                            Detail
                        </a>
                    </td>
                    <td class="py-3 px-5">
                        <a href="{{ route('user.edit', $user->id) }}" class="text-yellow-600 hover:underline">
                            Edit
                        </a>
                    </td>
                    <td class="py-3 px-5">
                        <form action="{{ route('user.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 font-semibold">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

@stop
