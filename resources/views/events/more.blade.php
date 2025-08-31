<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

@include('navbar')



<body>
    <div class="container mx-auto my-2 p-4">
        <h1 class="text-5xl font-bold text-center mb-8">{{ $event->title }}</h1>

        <img src="{{ asset('images/' . $event->image) }}" alt="{{ $event->title }}"
            class="mt-2 w-50 h-50 object-cover rounded-lg">

        <p class="mt-2 text-gray-600">Date: {{ $event->date }}</p>
        <p class="mt-4 text-lg">{{ $event->description }}</p> <!-- Assuming you have a description column -->

        @if(auth()->check() && auth()->user()->isAdmin())
        <div class="flex justify-between items-center mt-4">
            <!-- Edit Button - Left side -->
            <a href="{{ route('edit-event', $event->id) }}">
                <button class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">Edit</button>
            </a>

            <!-- Delete Button - Right side -->
            <form action="{{ route('delete-event', $event->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">Delete</button>
            </form>
        </div>
        @endif
    </div>
</body>
@include('footer')


</html>