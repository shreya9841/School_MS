

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body>
    <nav class="bg-gray-800 p-5 fixed left-0 right-0 top-0 z-50">
        <div class="container mx-auto flex items-center justify-between">
            <div class="text-white font-bold text-xl">ABC School</div>
            <ul class="flex space-x-4">
                <li><a href="/home" class="text-white">Home</a></li>
                <li><a href="/about" class="text-white">About</a></li>
                <li><a href="{{ route('notices.index') }}" class="text-white">Notices</a></li>
                <li><a href="/events" class="text-white">Events</a></li>
                <li><a href="#" class="text-white">Contact</a></li>
                @if (Auth::check())
                 <!-- <li><a href="/logout" class=" bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded-lg">Logout</a></li>  -->
                 <form action="/logout" method="POST">
                    @csrf
                    <li><button class=" bg-red-600 hover:bg-red-500 text-white py-2 px-4 rounded-lg">Logout</button></li>
                    <!-- <a href="/logout" class=" bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded-lg mt-4">Logout</a> -->
                </form> 
                @else
                <li><a href="/login" class="pl-3 bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded-lg">Login</a></li>
                <li><a href="/register" class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded-lg">Register</a></li>
                @endif
            </ul>
        </div>
    </nav>
    <div class="container mx-auto mt-4">
        @yield('content')
    </div>
</body>

</html>