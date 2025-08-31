<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body,
        html {
            margin-top: 75px;
            padding: 0;
            width: 100%;
            height: 100%;
        }
    </style>
</head>

<body class="bg-gray-300  ">

    @include('navbar')

   

    @php
    use App\Models\Notice;
    $notices = Notice::orderBy('date', 'desc')->take(4)->get();
    @endphp

    <div class=" relative w-full h-43 max-w-screen-lg mx-auto rounded-lg">
        <img src="images/school.jpg" alt="" class="w-full h-full object-cover rounded-lg">
        <div class="absolute inset-0 bg-blue-950 bg-opacity-50 flex flex-col items-center
         text-white p-6 pt-20 rounded-lg">
            <h1 class="text-3xl font-bold text-center">Welcome to ABC School</h1>
            <p class="mt-2 text-center">
                <span class="font-bold italic">"Inspiring Excellence, Nurturing Potential, and Shaping the Leaders of Tomorrow"</span>
                
            </p>
        </div>
    </div>

    <div class="mx-auto my-8 p-4 bg-white bg-opacity-80  rounded-lg">
        <h2 class="text-3xl font-bold text-center mb-4">About Us</h2>
        <p class="text-black">
            {{ Str::limit("ABC School is a renowned educational institution committed to 
                providing an exceptional learning environment for students. With a team of dedicated and 
                experienced educators, the school focuses on fostering academic excellence, creativity, 
                and critical thinking skills.ABC School offers a diverse curriculum that includes a blend
                of traditional and modern teaching methods, ensuring that students receive a well-rounded education.
                The school is equipped with state-of-the-art facilities, including well-stocked libraries, advanced
                science and computer labs, and spacious sports grounds. Extracurricular activities play a significant
                role at ABC School, promoting holistic development and encouraging students to explore their interests
                and talents.", 500, '...') }}
        </p>
        <div class="text-center my-4 ">
            <a href="{{ route('about') }}" class=" border-4 border-blue-800 text-blue-800
             hover:bg-blue-800 hover:border-0 hover:text-white py-2 px-4 rounded-lg">Read More</a>
        </div>
    </div>

    <div class="relative w-full h-49 rounded-lg max-w-screen-lg mx-auto px-4">
        <img src="images/school-art.jpg" alt="" class="w-full h-full object-cover rounded-lg">
        <div class="absolute inset-0 bg-blue-950 bg-opacity-90 flex flex-col items-center
         text-white p-6 pt-5 rounded-lg">
            <h1 class="text-3xl font-bold text-center mb-8">Notices</h1>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ($notices as $notice)
                <div class="bg-white p-4 rounded-lg shadow-md text-black">
                    <h2 class="text-2xl font-semibold bg-gray-700 text-white rounded-lg text-center">{{ $notice->title }}</h2>
                    <p class="mt-2">{{ $notice->description }}</p>
                    <p class="mt-2 text-gray-600"> Date: {{ date('F j, Y', strtotime($notice->date)) }}</p>
                </div>
                @endforeach
            </div>
            <div class="flex justify-center">
                <a href="{{ route('notices.index') }}">
                    <button class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-500 mt-10">
                        View Notices
                    </button>
                </a>
            </div>
        </div>
    </div>

    <div class="mx-auto my-8 p-4 bg-gray-400 bg-opacity-80  rounded-lg">
        <h2 class="text-3xl font-bold text-center mb-4">Events</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach ($events as $event)
            <a href="{{ route('events.more', $event->id) }}" class="block" >
            <div class="bg-white p-4 rounded-lg shadow-md text-black  hover: cursor-pointer transform hover:p-3.5 transition-all duration-100">
                <h2 class="text-2xl font-semibold bg-gray-700 text-white rounded-lg text-center py-2">
                    {{ $event->title }}
                </h2>
                <img src="{{ asset('images/' . $event->image) }}" alt="{{ $event->title }}"
                    class="mt-2 w-full h-48 object-cover rounded-lg">
                <p class="mt-2 text-gray-600">Date: {{ date('F j, Y', strtotime($event->date)) }}</p>
                <span class="text-blue-800 font-bold">Read More</span>
            </div>
            </a>
            @endforeach
        </div>
        <div class="flex justify-center">
            <a href="{{ route('events.index') }}">
                <button class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-500 mt-7">
                    View Events
                </button>
            </a>
        </div>
    </div>



    

    @include('footer')

    


</body>

</html>