<?php require base_path('views/partials/head.php') ?>
<?php require base_path('views/partials/nav.php') ?>
<?php require base_path('views/partials/banner.php') ?>

<main>
    <div class="mx-auto max-w-7xl py-6 sm:px-6 lg:px-8">
        <p class="mb-6">
            <a href="/movies" class="text-blue-500 underline">go back...</a>
        </p>

        <h2 class="text-xl font-semibold mb-4"><?= htmlspecialchars($movie['title']) ?></h2>

        <?php if (! empty($movie['review'])) : ?>
            <p class="mb-4"><?= htmlspecialchars($movie['review']) ?></p>
        <?php endif; ?>

        <?php if (! empty($movie['poster'])) : ?>
            <p class="text-gray-600"><?= htmlspecialchars($movie['poster']) ?></p>
        <?php endif; ?>

        <footer class="mt-6">
            <a href="/movie/edit?id=<?= $movie['id'] ?>" class="inline-flex justify-center rounded-md border border-transparent bg-gray-500 py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Edit</a>
        </footer>
    </div>
</main>

<?php require base_path('views/partials/footer.php') ?>
