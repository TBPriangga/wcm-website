<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Tailwind</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-4xl font-bold text-primary mb-4">WCM Website</h1>
        <p class="text-neutral-500 mb-4">Tailwind CSS is working! ✅</p>
        
        <div class="flex gap-2">
            <button class="btn-primary btn-touch">Primary Button</button>
            <button class="btn-secondary btn-touch">Secondary Button</button>
            <button class="btn-outline btn-touch">Outline Button</button>
        </div>

        <div class="card mt-8 p-6" x-data="{ count: 0 }">
            <h2 class="text-2xl font-semibold mb-4">Alpine.js Test</h2>
            <p class="mb-2">Count: <span x-text="count"></span></p>
            <button @click="count++" class="btn-primary">Increment</button>
        </div>
    </div>
</body>
</html>