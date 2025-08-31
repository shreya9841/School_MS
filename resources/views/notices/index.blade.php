<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

@include('navbar')


<body class="mt-20">

    <div class="container mx-auto my-2 p-4">
        <div class="flex justify-center">
            <h1 class="text-4xl font-bold mb-8 text-white bg-gray-800 rounded-lg p-3 inline-block">
                Notices
            </h1>
        </div>
        @if(auth()->check() && auth()->user()->isAdmin())
        <a href="{{ route('notices.create') }}" class="bg-yellow-500 hover:bg-yellow-600 text-white py-2 px-4 rounded-lg ">Create Notice</a>
        @endif
        <!-- <h1 class="mt-8 text-2xl font-bold">All Notices</h1> -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-8">
            @foreach ($notices as $notice)
            <div class=" bg-gray-300 p-4 rounded-lg shadow-md">
                <h2 class="text-2xl font-semibold">{{ $notice->title }}</h2>
                <p class="mt-2 text-justify">{{ $notice->description }}</p>
                <p class="mt-2 text-gray-600">Date: {{ $notice->date }}</p>

                @if(auth()->check() && auth()->user()->isAdmin())
                <div class="flex justify-between items-center mt-4">
                    <a href="{{ route('edit-notice', $notice->id) }}">
                        <button class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">Edit</button>
                    </a>

                    <form action="{{ route('delete-notice', $notice->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">Delete</button>
                    </form>
                </div>
                @endif
            </div>


            @endforeach
        </div>
    </div>
    @include('footer')


</body>

</html>