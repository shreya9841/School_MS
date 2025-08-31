<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"
        rel="stylesheet" />

    <style>
        .glow-facebook {
            text-shadow:0 0 5px #1877F2, 0 0 6px #1877F2;
             
        }
        
        .glow-instagram {
            text-shadow:0 0 5px #E4405F, 0 0 6px #E4405F;
             
        }
        .glow-twitter {
            text-shadow:0 0 5px #1DA1F2, 0 0 6px #1DA1F2;
             
        }
        .glowred {
            text-shadow: 0 0 5px #ff0000, 0 0 6px #ff0000;
        }
        .glow-whatsapp{
            text-shadow: 0 0 5px #25D366, 0 0 6px #25D366;

        }

    </style>
</head>

<body>
    <nav class="bg-gray-800 p-5 w-full">
        <div class="mx-auto flex items-center justify-between mt-8 pl-6 pr-6">
            <div class="text-white">
                <h1 class="font-bold text-xl">ABC School</h1>
                <p class="italic text-sm">"Shaping the Leaders of Tomorrow"</p>
            </div>
            <ul class="block space-y-2">
                <li><a href="/home" class="text-white">Home</a></li>
                <li><a href="/about" class="text-white">About</a></li>
                <li><a href="{{ route('notices.index') }}" class="text-white">Notices</a></li>
                <li><a href="/events" class="text-white">Events</a></li>
                <li><a href="#" class="text-white">Contact</a></li>
            </ul>
            <ul class="block space-y-2">
                <li><a href="/home" class="text-white">Home</a></li>
                <li><a href="/about" class="text-white">About</a></li>
                <li><a href="{{ route('notices.index') }}" class="text-white">Notices</a></li>
                <li><a href="/events" class="text-white">Events</a></li>
                <li><a href="#" class="text-white">Contact</a></li>
            </ul>
            <div class="text-white">
                <h1 class="pb-2 text-xl font-bold">Join Our Social Media</h1>
                <div class="flex space-x-6 pb-5 text-xl">
                    <i class="fa-brands fa-facebook glow-facebook"></i>
                    <i class="fa-brands fa-instagram glow-instagram"></i>
                    <i class="fa-brands fa-twitter glow-twitter"></i>
                    <i class="fa-brands fa-youtube glowred"></i>
                    <i class="fa-brands fa-whatsapp glow-whatsapp"></i>
                </div>
                <h2 class="pb-1 text-xl font-bold mt-5">Contact Us</h2>
                <i class="fas fa-envelope"></i> <span class="ml-2 text-sm">example@gmail.com</span><br>
                <i class="fa-solid fa-location-dot"></i> <span class="ml-2 text-sm">Address, Kathmandu, Nepal</span><br>
                <i class="fa-solid fa-phone"></i> <span class="ml-2 text-sm">01-1234567 | 01-9876543</span>
            </div>
        </div>
        <div class="text-white mt-9 text-center text-sm font-serif">
            <p>© 2025 ABC Secondary School, Nepal. All rights reserved.</p>
            <h3>School Management System by Shreya</h3>
        </div>
    </nav>
</body>

</html>