<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Notice</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex items-center justify-center min-h-screen bg-gray-200">
    <div class="w-full max-w-md bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-3xl font-semibold text-center text-gray-800 mb-4">Add New Notice</h1>

        <!-- Display Validation Errors -->
        @if ($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-3 mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Notice Form -->
        <form action="{{ route('notices.store') }}" method="POST" class="space-y-4">
            @csrf
            
            <!-- Notice Title -->
            <label for="title" class="block text-lg font-medium text-gray-900">Title</label>
            <input type="text" name="title" id="title" required
                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">

            <!-- Notice Description -->
            <label for="description" class="block text-lg font-medium text-gray-900">Description</label>
            <textarea name="description" id="description" rows="3" required
                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>

            <!-- Notice Date -->
            <label for="date" class="block text-lg font-medium text-gray-900">Date</label>
            <input type="date" name="date" id="date" required
                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">

            <!-- Submit Button -->
            <input type="submit" value="Add Notice" class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded-lg cursor-pointer">
        </form>
    </div>
</body>

</html>
