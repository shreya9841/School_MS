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
        <h1 class="text-3xl font-semibold text-center text-gray-800 mb-4">Edit Notice</h1>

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
        <form action="{{ route('update-notice', $notice->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <!-- Notice Title -->
            <label for="title" class="block text-lg font-medium text-gray-900">Title</label>
            <input type="text" name="title" id="title" value="{{$notice->title}}" required
                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">

            <!-- Notice Description -->
            <label for="description" class="block text-lg font-medium text-gray-900">Description</label>
            <textarea name="description" id="description" rows="3" required
                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2
                 focus:ring-blue-500">{{$notice->description}}</textarea>

            <!-- Notice Date -->
            <label for="date" class="block text-lg font-medium text-gray-900">Date</label>
            <input type="date" name="date" id="date" value="{{$notice->date}}" required
                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">

            <div class="flex justify-between items-center mt-4">
                <!-- Submit Button -->
                <button type="submit"
                    class=" bg-pink-500 hover:bg-pink-600 text-white py-2 px-4 rounded-lg">
                    Edit Notice
                </button>


                <a href="{{ route('notices.index') }}">
                    <button class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">Cancel</button>
                </a>
            </div>


        </form>
    </div>
</body>

</html>