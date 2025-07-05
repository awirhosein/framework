@extends('main')

<form action="" method="POST" class="max-w-sm w-full mx-auto space-y-5 bg-white p-6 rounded-xl border border-gray-200 shadow">
    <h2 class="text-xl font-semibold text-gray-800 text-center">Login</h2>

    <div>
        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
        <input type="email" id="email" name="email" value="<?= old('email'); ?>"
               class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">

        <?php if ($message = error('email')): ?>
            <div class="text-red-500 text-sm mt-2"><?= $message; ?></div>
        <?php endif; ?>
    </div>

    <div>
        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
        <input type="password" id="password" name="password"
               class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">

        <?php if ($message = error('password')): ?>
            <div class="text-red-500 text-sm mt-2"><?= $message; ?></div>
        <?php endif; ?>
    </div>

    <div class="flex items-center justify-between">
        <label class="flex items-center text-sm text-gray-600">
            <input type="checkbox" class="h-4 w-4 text-blue-600 border-gray-300 rounded">
            <span class="ml-2">Remember me</span>
        </label>
        <a href="#" class="text-sm text-blue-600 hover:underline">Forgot password?</a>
    </div>

    <button type="submit"
            class="w-full py-2 px-4 bg-blue-600 text-white font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
        Login
    </button>
</form>
