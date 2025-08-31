<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex items-center justify-center min-h-screen bg-gray-200 ">
    <div class="w-full max-w-md bg-gray-400 p-6 rounded-lg shadow-md">
        <h1 class="text-3xl font-semibold text-center text-gray-800 mb-4">Edit Member Details</h1>

        <form action="{{ route('update-user', $users->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PATCH')

            <label for="name" class="block text-lg font-medium text-gray-900">Name</label>
            <input type="text" name="name" id="name" value="{{$users->name}}"
                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">

            <label for="email" class="block text-lg font-medium text-gray-900">Email</label>
            <input type="email" name="email" id="email" value="{{$users->email}}"
                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">

            <label for="password" class="block text-lg font-medium text-gray-900">Password</label>
            <input type="password" name="password" id="password"
                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">

            @if(auth()->user()->isAdmin())
            <label for="role" class="block text-lg font-medium text-gray-900">Role</label>
            <input type="radio" name="role" id="user" value="user" {{ $users->role == 'user' ? 'checked' : '' }}
                class="w-4 h-4"> <span class="text-lg">User</span>

            <input type="radio" name="role" id="teacher" value="teacher" {{ $users->role == 'teacher' ? 'checked' : '' }}
                class="w-4 h-4 ml-5"><span class="text-lg">Teacher</span>

            <input type="radio" name="role" id="admin" value="admin" {{ $users->role == 'admin' ? 'checked' : '' }}
                class="w-4 h-4 ml-5"><span class="text-lg">Admin</span>
            <br>
            @endif

            

            <div class="flex justify-between">
                <!-- Upadte Button -->
                <!-- <a href="{{ route('index') }}">
                    <button type="submit"
                        class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded-lg cursor-pointer">
                        Update
                    </button>
                </a> -->
                <input type="submit" value="Update" class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded-lg cursor-pointer">
                <a href="/index" class="bg-gray-500 hover:bg-gray-600 text-white py-2 px-4 rounded-lg text-center">Cancel</a>

            </div>
        </form>
    </div>

</body>

</html>