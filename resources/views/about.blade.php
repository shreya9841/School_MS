<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-blue-100 mt-20">
    @include('navbar')
    <div class="mx-auto my-2 p-4 ">
        <div class="flex justify-center ">
            <h1 class="text-5xl font-bold mb-8 text-white bg-gray-800 rounded-lg p-2 inline-block">
                About Us
            </h1>
        </div>

        <div class="grid grid-cols-2  items-center">

            <div class="bg-blue-300 rounded-lg m-4">
                <p class="m-8 text-justify py-4">
                    ABC School is a renowned educational institution committed to providing
                    an exceptional learning environment for students. With a team of dedicated
                    and experienced educators, the school focuses on fostering academic excellence,
                    creativity, and critical thinking skills. ABC School offers a diverse curriculum
                    that includes a blend of traditional and modern teaching methods, ensuring that
                    students receive a well-rounded education. The school is equipped with state-of-the-art
                    facilities, including well-stocked libraries, advanced science and computer labs,
                    and spacious sports grounds. Extracurricular activities play a significant role at
                    ABC School, promoting holistic development and encouraging students to explore their
                    interests and talents. Through a supportive and inclusive atmosphere, ABC School aims to
                    nurture the next generation of leaders, innovators, and responsible global citizens.
                </p>
            </div>
            <div class="w-4/5 mx-auto mb-10">
                <img src="images/aboutimg.png" alt="About Image" class="mx-auto">
            </div>


            <div class="w-3/4 mx-auto">
                <img src="images/aboutimg.png" alt="About Image" class="mx-auto">
            </div>
            <div class="bg-blue-300 rounded-lg m-4">
                <p class="m-8 text-justify py-4">
                    At ABC School, the holistic development of students is at the core of its mission.
                    The school emphasizes the importance of not only academic achievement but also character
                    building, ethical values, and social responsibility. Students at ABC School are encouraged
                    to engage in community service projects, fostering a sense of empathy and global
                    citizenship. The faculty at ABC School is dedicated to creating a nurturing and
                    inclusive environment where every student feels valued and supported. By providing
                    a range of extracurricular activities, including arts, sports, and technology clubs,
                    the school ensures that students have ample opportunities to discover and pursue
                    their passions. ABC School's commitment to excellence is reflected in its continuous
                    efforts to innovate and integrate new educational technologies, preparing students
                    to thrive in an ever-evolving world.
                </p>
            </div>
        </div>
    </div>
   
    @include('footer')
</body>


</html>