<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">
    @include('navbar')


    @if(auth()->user()->isAdmin())
    <form action="{{ route('index') }}" method="GET" class="flex items-center justify-center mt-3  space-x-2 mb-8">
        <input type="text" name="search" placeholder="Search users..." value="{{ request('search') }}"
            class="px-4 py-2 border border-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        <button type="submit" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-500">Search</button>
    </form>
    <!-- <div class="flex justify-center mt-16">
        <h1 class="text-2xl font-semibold text-center bg-gray-200 p-4 border border-gray-400 rounded-lg inline-block">
            Edit and Delete Members
        </h1>
    </div> -->

    <h1 class="mt-20 text-2xl font-bold text-center">Edit and Delete Members</h1>
    @else
    
    <h1 class="mt-20 text-2xl font-bold text-center">Edit Profile</h1>
    @endif
    <div class="flex justify-center mt-2">
        <table class="border-collapse border border-gray-900 table-auto bg-gray-200">
            <tr class="border border-gray-900 bg-gray-800 text-white">
                <th class="px-4 py-2">Id</th>
                <th class="px-4 py-2">Name</th>
                <th class="px-4 py-2">Email</th>
                <th class="px-4 py-2">Role</th>
                <th class="px-4 py-2">Class</th>
                <th class="px-4 py-2">Edit</th>
                @if(auth()->user()->isAdmin())
                <th class="px-4 py-2">Delete</th>
                @endif
            </tr>
            @foreach($users as $item)
            <tr class="border border-gray-900">
                <td class="border border-gray-900 px-4 py-2">{{ $item->id }}</td>
                <td class="border border-gray-900 px-4 py-2">{{ $item->name }}</td>
                <td class="border border-gray-900 px-4 py-2">{{ $item->email }}</td>
                <td class="border border-gray-900 px-4 py-2">{{ $item->role }}</td>
                <td class="border border-gray-900 px-4 py-2">{{ $item->class_id }}</td>
                <td class="px-4 py-2">
                    <a href="{{ route('edit-user', $item->id) }}">
                        <button class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">Edit</button>
                    </a>
                </td>
                @if(auth()->user()->isAdmin())
                <td class="px-4 py-2">
                    <form action="{{ url('/delete-name/'.$item->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">Delete</button>
                    </form>
                </td>
                @endif
            </tr>
            @endforeach
        </table>
    </div>


</body>

</html>