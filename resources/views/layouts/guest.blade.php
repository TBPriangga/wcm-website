<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="WCM Website - Website Gereja">
    <title>@yield('title', 'WCM Website')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-neutral-50">
    <!-- Main Content -->
    <div class="min-h-screen flex flex-col justify-center py-6 sm:py-12 px-4 sm:px-6 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <!-- Logo -->
            <div class="flex justify-center mb-6">
                <div class="w-16 h-16 bg-primary-500 rounded-full flex items-center justify-center">
                    <span class="text-white text-2xl font-bold">W</span>
                </div>
            </div>
            
            <!-- Title -->
            <h2 class="text-center text-3xl font-bold text-neutral-500 mb-2">
                @yield('heading', 'WCM Website')
            </h2>
            
            @if(isset($subtitle))
            <p class="text-center text-neutral-400 mb-8">
                {{ $subtitle }}
            </p>
            @endif
        </div>

        <!-- Card -->
        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
            <div class="card p-6 sm:p-8">
                <!-- Flash Messages -->
                @if(session('success'))
                <div class="mb-4 p-4 bg-green-50 border border-green-200 text-green-800 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
                @endif

                @if(session('error'))
                <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-800 rounded-lg text-sm">
                    {{ session('error') }}
                </div>
                @endif

                @if($errors->any())
                <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-800 rounded-lg text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <!-- Content -->
                @yield('content')
            </div>

            <!-- Footer Links -->
            <div class="mt-6">
                @yield('footer')
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="py-6 text-center text-sm text-neutral-400">
        <p>&copy; {{ date('Y') }} WCM Website. All rights reserved.</p>
    </footer>
</body>
</html>