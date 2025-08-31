<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex items-center justify-center min-h-screen bg-gray-200 ">
    <div class="w-full max-w-md bg-gray-400 p-4 rounded-lg shadow-md">
        <h1 class="text-3xl font-semibold text-center text-gray-800 mb-4"> Add New Members</h1>

        @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{route('store')}}" method="POST" class="space-y-4">
            @csrf
            <label for="name" class="block text-lg font-medium text-gray-900">Name</label>
            <input type="text" name="name" id="name" required
                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">

            <label for="email" class="block text-lg font-medium text-gray-900">Email</label>
            <input type="email" name="email" id="email" required
                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">

            <label for="password" class="block text-lg font-medium text-gray-900">Password</label>
            <input type="text" name="password" id="password" required
                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">

            <label for="role" class="block text-lg font-medium text-gray-900">Role</label>

            <input type="radio" name="role" id="user" value="user"
                class="w-4 h-4"> <span class="text-lg">User</span>

            <input type="radio" name="role" id="teacher" value="teacher"
                class="w-4 h-4 ml-5"><span class="text-lg">Teacher</span>


            <input type="radio" name="role" id="admin" value="admin"
                class="w-4 h-4 ml-5"><span class="text-lg">Admin</span>
            <br>

            <select name="class_id" id="class_id" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">-- Select Class --</option>
                @foreach($classes as $class)
                <option value="{{ $class->id }}">{{ $class->name }}</option>
                @endforeach
            </select>



            <div class="flex justify-between">

                <input type="submit" class=" bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded-lg">
                <a href="/home" class=" bg-gray-500 hover:bg-gray-600 text-white py-2 px-4 rounded-lg">Cancel</a>
            </div>
        </form>
    </div>

</body>

</html>