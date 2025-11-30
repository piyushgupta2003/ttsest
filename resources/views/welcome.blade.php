<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans flex items-center justify-center min-h-screen">
    <div class="absolute top-4 right-4 space-x-4">
        <a class="rounded px-4 py-2 text-blue-500 hover:bg-blue-100" href="/about">About</a>
        <a class="rounded px-4 py-2 text-blue-500 hover:bg-blue-100" href="/teas">Teas</a>
    </div>
    <div class="hello-card">
        <h1 class="text-5xl font-bold mb-4">Hello</h1>
        <p class="text-lg opacity-90">Welcome to your new app</p>
    </div>
</body>
</html>