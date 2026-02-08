<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Data</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-neutral-50">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-primary-500 mb-8">Database Test</h1>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($data as $table => $count)
                <div class="card p-6">
                    <h3 class="text-xl font-semibold mb-2 capitalize">{{ str_replace('_', ' ', $table) }}</h3>
                    <p class="text-3xl font-bold text-primary-500">{{ $count }}</p>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            <h2 class="text-2xl font-bold mb-4">Admin Login</h2>
            <div class="card p-6">
                <p><strong>Email:</strong> admin@wcm.com</p>
                <p><strong>Password:</strong> password</p>
            </div>
        </div>

        <div class="mt-8">
            <h2 class="text-2xl font-bold mb-4">User Accounts</h2>
            <div class="card p-6">
                <ul class="space-y-2">
                    <li><strong>john@example.com</strong> - password</li>
                    <li><strong>jane@example.com</strong> - password</li>
                    <li><strong>michael@example.com</strong> - password</li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>