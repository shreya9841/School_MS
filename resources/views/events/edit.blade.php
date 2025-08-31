<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Event</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex items-center justify-center min-h-screen bg-gray-100">
    <div class="w-full max-w-lg bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-3xl font-semibold text-center text-gray-800 mb-4">Edit Event</h1>

        <!-- Display validation errors -->
        @if ($errors->any())
        <div class="mb-4 text-red-500">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('update-event', $event->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <!-- Title -->
            <label for="title" class="block text-lg font-medium text-gray-900">Title</label>
            <input type="text" name="title" id="title" value="{{$event->title}}" required
                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">

            <!-- Image -->
            <label for="image" class="block text-lg font-medium text-gray-900">Upload Image</label>
            <input type="file" name="image" id="image" value="{{$event->image}}"
                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">

            <!-- Description -->
            <label for="description" class="block text-lg font-medium text-gray-900">Description</label>
            <textarea name="description" id="description" rows="4" required
                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2
                 focus:ring-blue-500">{{ $event->description }}</textarea>

            <!-- Date -->
            <label for="date" class="block text-lg font-medium text-gray-900">Event Date</label>
            <input type="date" name="date" id="date" value="{{$event->date}}" required
                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">

            <!-- Submit Button -->
            <button type="submit"
                class="w-full bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded-lg">
                Edit Event
            </button>
        </form>
    </div>
</body>
</html>
