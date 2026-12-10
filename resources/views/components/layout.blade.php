<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Information</title>
    @vite(['resources/css/app.css']) 
</head>
<body>

    @if (session('success'))
    <div id="flash" class="p-4 text-center bg-green-50 text-green-500 font-bold">
        {{ session('success')}}
    </div>
    @endif
    
    <div class="container">
        <header class="flex items-center justify-between border-b-2 border-gray-200 pb-4 mb-8">
    
    <a href="{{ route('student.index') }}">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-red-500 whitespace-nowrap m-0">Student Information</h1>
    </a>

    <nav class="flex items-center gap-5">
        @guest
            <a href="{{ route('show.login') }}" class="font-bold text-gray-600 hover:text-indigo-600 transition-colors">Login</a>
            <a href="{{ route('show.register') }}" class="font-bold text-gray-600 hover:text-indigo-600 transition-colors">Register</a>
        @endguest

        @auth
            <a href="{{ route('student.index') }}" class="font-bold text-gray-600 hover:text-indigo-600 transition-colors">All Students</a>
            
            <a href="{{ route('student.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md font-bold shadow-sm transition-colors whitespace-nowrap">
                Create Student
            </a>
            
            <span class="font-bold text-gray-600 border-r-2 border-gray-200 pr-5 truncate max-w-[120px] sm:max-w-[200px]">
                Hi there, {{ Auth::user()->name }}
            </span>
            
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="font-bold text-gray-600 hover:text-indigo-600 cursor-pointer bg-transparent border-none p-0">
                    Logout
                </button>
            </form>
        @endauth
    </nav>
</header>

        <main>
            {{ $slot }}
        </main>

    </div>

</body>
</html>