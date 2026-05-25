<?php require base_path('views/partials/head.php') ?>
<?php require base_path('views/partials/nav.php') ?>
<?php require base_path('views/partials/banner.php') ?>

<main>
    <div class="mx-auto max-w-7xl py-6 sm:px-6 lg:px-8">
        <ul>
            <?php foreach ($movies as $movie) : ?>
                <li>
                    <a href="/movie?id=<?= $movie['id'] ?>" class="text-blue-500 hover:underline">
                        <?= htmlspecialchars($movie['title']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>

        <p class="mt-6">
            <a href="/movies/create" class="text-blue-500 hover:underline">Create Movie</a>
        </p>
    </div>
</main>

<?php require base_path('views/partials/footer.php') ?>
