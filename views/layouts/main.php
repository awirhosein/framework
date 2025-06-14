<!doctype html>
<html>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
    <nav class="bg-white border-b border-gray-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <div class="text-2xl font-bold text-gray-800">
                    MyLogo
                </div>
                <div class="flex space-x-8">
                    <a href="/" class="text-gray-700 hover:text-blue-600 text-sm font-medium">Home</a>
                    <a href="/contact" class="text-gray-700 hover:text-blue-600 text-sm font-medium">Contact</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="m-5">
        {{ content }}
    </div>
</body>
</html>