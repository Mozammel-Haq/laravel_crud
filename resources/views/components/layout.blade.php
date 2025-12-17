@vite(['resources/css/app.css', 'resources/js/app.js'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <header class="bg-gradient-to-r from-blue-600 to-indigo-800 text-white py-4">
        <div class="container mx-auto flex justify-between items-center px-10 sm:px-8 lg:px-14">
            <!-- Logo Section -->
            <div class="flex items-center space-x-2">
                <div class="w-8 h-8 bg-yellow-400 rounded-full flex items-center justify-center shadow-lg">
                    <span class="font-bold text-lg text-black">X</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-gray-100">Laravel</h1>
            </div>

            <!-- Navigation Links -->
            <nav>
                <ul class="hidden sm:flex space-x-8 text-lg">
                    <li><x-nav-link href='/'>Home</x-nav-link></li>
                    <li><x-nav-link href='/customers'>Customers</x-nav-link></li>
                    <li><a href="/login" class="bg-white px-6 rounded-2xl py-2 transition-colors duration-300 text-black">Login</a></li>
                    <li><a href="/signup" class="outline outline-white hover:bg-white hover:text-black px-6 rounded-2xl py-2 ">Sign Up</a></li>
                </ul>
            </nav>

            <!-- Mobile Hamburger Menu -->
            <button class="sm:hidden text-2xl" id="hamburger-btn">
                <span class="block w-6 h-0.5 bg-white mb-1"></span>
                <span class="block w-6 h-0.5 bg-white mb-1"></span>
                <span class="block w-6 h-0.5 bg-white"></span>
            </button>
        </div>

        <!-- Mobile Menu (Hidden by default) -->
        <div id="mobile-menu" class="sm:hidden hidden bg-gradient-to-r from-blue-600 to-indigo-800 py-6">
            <div class="container mx-auto px-6">
                <ul class="text-white text-center space-y-6">
                   <li><x-nav-link href='/'>Home</x-nav-link></li>
                    <li><x-nav-link href='/customers'>Customers</x-nav-link></li>
                    <li><a href="#services" class="bg-white px-6 rounded-2xl py-2 transition-colors duration-300 text-black">Login</a></li>
                    <li><a href="#contact" class="outline outline-white hover:bg-white hover:text-black px-6 rounded-2xl py-2 mt-4">Sign Up</a></li>
                </ul>
            </div>
        </div>
    </header>


    {{$slot}}

    
    <script>
        const hamburgerBtn = document.getElementById('hamburger-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        
        hamburgerBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    </script>
</body>
</html>