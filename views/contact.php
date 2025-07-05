@extends('main')

<section class="max-w-2xl mx-auto p-6 bg-white border border-gray-200 rounded-xl shadow-md">
    <h2 class="text-2xl font-semibold mb-6 text-gray-800">Contact Us</h2>
    <form action="" method="POST" class="space-y-4">
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
            <input type="text" id="name" name="name" value="<?= old('name'); ?>"
                   class="mt-1 p-2 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">

            <?php if ($message = error('name')): ?>
                <div class="text-red-500 text-sm mt-2"><?= $message; ?></div>
            <?php endif; ?>
        </div>
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
            <input type="email" id="email" name="email" value="<?= old('email'); ?>"
                   class="mt-1 p-2 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">

            <?php if ($message = error('email')): ?>
                <div class="text-red-500 text-sm mt-2"><?= $message; ?></div>
            <?php endif; ?>
        </div>
        <div>
            <label for="message" class="block text-sm font-medium text-gray-700">Message</label>
            <textarea id="message" name="message" rows="5"
                      class="mt-1 p-2 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500"><?= old('message'); ?></textarea>

            <?php if ($message = error('message')): ?>
                <div class="text-red-500 text-sm mt-2"><?= $message; ?></div>
            <?php endif; ?>
        </div>
        <div>
            <button type="submit"
                    class="inline-flex justify-center px-4 py-2 bg-blue-600 text-white font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                Send Message
            </button>
        </div>
    </form>
</section>
