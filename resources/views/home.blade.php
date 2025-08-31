<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body class="mt-20">
    @extends('navbar')

    @section('content')

    <!-- <h1 class="text-5xl font-bold">Welcome to Home page</h1> -->

    @if(auth()->user()->isAdmin())

    <h1 class="mt-4 mb-6 text-5xl font-bold">Welcome, Admin</h1>

    @elseif (auth()->user()->isTeacher())
    <h1 class="mt-4 mb-6 text-5xl font-bold">Welcome, Teacher</h1>
    @else
    <h1 class="mt-4 mb-6 text-5xl font-bold">Welcome,{{$users->name}}</h1>
    @endif

    <div class="grid grid-cols-2 gap-8 items-center ">
        @if(auth()->user()->isAdmin())
        <div class="bg-yellow-200 h-40 rounded-lg flex flex-col justify-between items-center p-7">
            <p class="text-2xl font-semibold">Create New Members</p>
            <a href="/create" class="bg-yellow-500 hover:bg-yellow-600 text-white py-2 px-4 rounded-lg">Create</a>
        </div>

        @endif
        <div class="bg-orange-200 h-40 rounded-lg flex flex-col justify-between items-center p-7">
            @if(auth()->user()->isAdmin())
            <p class="text-2xl font-semibold">View and Edit Existing Members</p>
            @else
            <p class="text-2xl font-semibold">View Profile</p>
            @endif
            <a href="{{ route('index') }}" class=" bg-orange-500 hover:bg-orange-600 text-white 
                                                    py-2 px-4 rounded-lg">Index</a>

        </div>

        <div class="bg-pink-200 h-40 rounded-lg flex flex-col justify-between items-center p-7">
            <p class=" text-2xl font-semibold">View Homework</p>
            <a href="{{ route('home') }}" class=" bg-pink-500 hover:bg-pink-600
         text-white py-2 px-4 rounded-lg">Homework</a>

        </div>
        <div class="bg-purple-200 h-40 rounded-lg flex flex-col justify-between items-center p-7">
            <p class="text-2xl font-semibold">View Attendance</p>
            <a href="{{ route('home') }}" class=" bg-purple-500 hover:bg-purple-600
         text-white py-2 px-4 rounded-lg">Attendence</a>

        </div>
    </div>



    @endsection
</body>

</html>