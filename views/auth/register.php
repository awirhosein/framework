@extends('main')

<form action="" method="POST" class="max-w-sm w-full mx-auto space-y-5 bg-white p-6 rounded-xl border border-gray-200 shadow">
    <h2 class="text-xl font-semibold text-gray-800 text-center">Create an Account</h2>

    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
        <input type="text" id="name" name="name" value="<?= old('name'); ?>"
               class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm">

        <?php if ($message = error('name')): ?>
            <div class="text-red-500 text-sm mt-2"><?= $message; ?></div>
        <?php endif; ?>
    </div>

    <div>
        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
        <input type="email" id="email" name="email" value="<?= old('email'); ?>"
               class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm">

        <?php if ($message = error('email')): ?>
            <div class="text-red-500 text-sm mt-2"><?= $message; ?></div>
        <?php endif; ?>
    </div>

    <div>
        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
        <input type="password" id="password" name="password" value="<?= old('password'); ?>"
               class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm">

        <?php if ($message = error('password')): ?>
            <div class="text-red-500 text-sm mt-2"><?= $message; ?></div>
        <?php endif; ?>
    </div>

    <div>
        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" value="<?= old('password_confirmation'); ?>"
               class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm">

        <?php if ($message = error('password_confirmation')): ?>
            <div class="text-red-500 text-sm mt-2"><?= $message; ?></div>
        <?php endif; ?>
    </div>

    <button type="submit"
            class="w-full py-2 px-4 bg-blue-600 text-white font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
        Register
    </button>

    <p class="text-center text-sm text-gray-600">
        Already have an account?
        <a href="/login" class="text-blue-600 hover:underline">Login</a>
    </p>
</form>
