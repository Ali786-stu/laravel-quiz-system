<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100">

    <!-- Navbar -->
    <nav class="bg-white shadow-md px-6 py-4 flex items-center justify-between">
        
        <!-- Left Logo -->
        <div class="text-2xl font-bold text-blue-600 tracking-wide cursor-pointer">
            Quiz System
        </div>

        <!-- Right Menu -->
        <div class="flex items-center space-x-6 text-gray-700 font-medium">

            <a href="#" 
               class="hover:text-blue-600 transition duration-300">
                Categories
            </a>

            <a href="#" 
               class="hover:text-blue-600 transition duration-300">
                Quiz
            </a>

            <span class="inline-flex items-center px-3 py-1 rounded-lg 
             text-gray-600 cursor-pointer
             hover:bg-blue-600 hover:text-white 
             transition duration-300">
    
    Welcome 
    <span class="ml-1 font-semibold">
        {{ $name }}
    </span>

</span>


            <a href="#" 
               class="bg-blue-500 text-white px-4 py-2 rounded-lg 
                      hover:bg-blue-600 transition duration-300">
                Logout
            </a>
        </div>
    </nav>

</body>
</html>
