<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi primer proyecto</title>
    @vite(['resources/css/app.css'])
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bree+Serif&display=swap" rel="stylesheet">
</head>
<body class="bg-gradient-to-r from-blue-500 via-slate-900 to-black">
    <h1 class="text-white text-center text-5xl bree-serif-regular">Hola mundo xdd</h1>
    <div class="flex justify-center mt-10">
        <x-button onclick="window.location.href='{{route('login')}}'" class="text-white bg-blue-600 rounded hover:bg-blue-300 transition duration-300 px-6 py-4">
            Click me
        </x-button>
    </div>
    <br></br>
    <livewire:lista-productos/>
</body>
</html>