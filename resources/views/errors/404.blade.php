<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Page Not Found</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="bg-gradient-to-br from-blue-50 via-purple-50 to-pink-50 dark:from-gray-950 dark:via-purple-950 dark:to-gray-950 text-gray-900 dark:text-white">
    <div class="min-h-screen flex flex-col items-center justify-center px-4">
        <!-- Background decoration -->
        <div class="fixed inset-0 overflow-hidden pointer-events-none">
            <div
                class="absolute top-0 left-1/4 w-96 h-96 bg-blue-400/20 rounded-full mix-blend-multiply filter blur-3xl dark:opacity-30">
            </div>
            <div
                class="absolute top-1/3 right-1/4 w-96 h-96 bg-purple-400/20 rounded-full mix-blend-multiply filter blur-3xl dark:opacity-30">
            </div>
            <div
                class="absolute bottom-0 right-1/3 w-96 h-96 bg-pink-400/20 rounded-full mix-blend-multiply filter blur-3xl dark:opacity-30">
            </div>
        </div>

        <!-- Content -->
        <div class="relative z-10 text-center">
            <h1
                class="mb-4 text-9xl font-black bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-purple-600">
                404</h1>
            <h2 class="mb-4 text-4xl font-bold">Page Not Found</h2>
            <p class="mb-8 text-lg text-gray-600 dark:text-gray-400 max-w-md">Sorry, the page you're looking for doesn't
                exist. It might have been moved or deleted.</p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('home') }}"
                    class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-blue-600 to-purple-600 px-8 py-4 font-semibold text-white shadow-lg shadow-blue-500/30 transition-all duration-300 hover:from-blue-500 hover:to-purple-500">
                    ← Back Home
                </a>
                <a href="{{ route('blog.index') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-gray-300 dark:border-gray-600 px-8 py-4 font-semibold text-gray-700 dark:text-gray-300 transition-all duration-300 hover:bg-gray-100 dark:hover:bg-gray-800/50">
                    Explore Blog
                </a>
            </div>
        </div>
    </div>
</body>

</html>
