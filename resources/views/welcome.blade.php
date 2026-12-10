<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
    @vite('resources/css/app.css') 
</head>

<body class="min-h-screen flex flex-col items-center justify-center bg-gray-50">
    
    <h1 class="text-5xl font-extrabold text-indigo-600 mb-4">
        Hello and Welcome to SIM
    </h1>
    
    <p class="text-xl text-gray-600 mb-8">
        Press Enter
    </p>
    
    <a href="/student" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-10 rounded-full shadow-lg transition-transform transform hover:scale-105">
        Enter
    </a>

</body>
</html>