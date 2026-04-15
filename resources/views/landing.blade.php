<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invent App | Landing</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-900">

    <nav class="flex items-center justify-between px-8 py-6 bg-white shadow-sm">
        <div class="text-2xl font-bold text-blue-600">Invent<span class="text-gray-800">App</span></div>
        <div>
            <a href="{{ route('login') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-semibold transition duration-300">
                Login
            </a>
        </div>
    </nav>

    <main class="flex flex-col items-center justify-center text-center px-4 mt-20">
        <h1 class="text-5xl md:text-6xl font-extrabold tracking-tight text-gray-900 mb-6">
            Kelola Inventaris Jadi <br> <span class="text-blue-600">Lebih Mudah.</span>
        </h1>
    </main>
</body>
</html>