@extends('main')

<div class="container mx-auto">
    <?php if ($message = session()->getFlash('success')): ?>
        <div class="mb-4 rounded-lg bg-green-100 px-4 py-3 text-green-800 shadow">
            <?= $message; ?>
        </div>
    <?php endif; ?>
</div>

<div class="flex items-center justify-center h-100 w-full">
    <h1 class="text-3xl underline">
        Welcome, <?= $name; ?>
    </h1>
</div>
