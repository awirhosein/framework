<!doctype html>
<html>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>{{ title }}</title>
</head>
<body>
    <nav class="bg-white border-b border-gray-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center h-16">
                <a href="/" class="text-2xl font-bold text-gray-800">
                    Website
                </a>
                <div class="flex justify-between w-full ml-5">
                    <?php if (auth()->check()): ?>
                        <div class="flex space-x-4">
                            <a href="/" class="text-gray-700 hover:text-blue-600 text-sm font-medium">Home</a>
                            <a href="/contact" class="text-gray-700 hover:text-blue-600 text-sm font-medium">Contact</a>
                        </div>
                        <div class="flex space-x-4">
                            <a href="/profile" class="text-gray-700 hover:text-blue-600 text-sm font-medium">
                                Profile
                            </a>
                            <a href="/logout" class="text-gray-700 hover:text-blue-600 text-sm font-medium">
                                <?= auth()->user()->name; ?> (Logout)
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="flex space-x-4"></div>
                        <div class="flex space-x-4">
                            <a href="/login" class="text-gray-700 hover:text-blue-600 text-sm font-medium">Login</a>
                            <a href="/register" class="text-gray-700 hover:text-blue-600 text-sm font-medium">Register</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <div class="m-5">
        {{ content }}
    </div>
</body>
</html>