<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>


<body class="flex items-center justify-center min-h-screen bg-gray-200 ">
    <div class="w-full max-w-md bg-gray-400 p-6 rounded-lg shadow-md" >

        <h1 class="text-3xl font-semibold text-center text-gray-800 mb-4">Login</h1>

        <!-- Display Errors -->
        @if ($errors->any())
        <p style="color: red;">{{ $errors->first('email') }}</p>
        @endif

        <form action="/login" method="POST" class="space-y-4">
            @csrf
            <label for="email" class="block text-lg font-medium text-gray-900">Email</label>
            <input type="email" name="email" id="email" required
                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            

            <label for="password" class="block text-lg font-medium text-gray-900">Password</label>
            <input type="text" name="password" id="password" required
            class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            

            <p class="text-center text-sm text-gray-800">Don't have an account?Please <a href="/register" class="text-blue-900 font-semibold hover:underline">Register</a> </p>
            
            <div class="flex justify-between">

                <input type="submit" class=" bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded-lg">
                
                <a href="/" class=" bg-gray-500 hover:bg-gray-600 text-white py-2 px-4 rounded-lg">Cancel</a>
                
            </div>
            


        </form>
        
    </div>
</body>

</html>