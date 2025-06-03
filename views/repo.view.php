<?php require("partials/head.php"); ?>
<?php require("partials/nav.php"); ?>
<?php require("partials/banner.php"); ?>

<main>
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <a href="/repos" class="text-blue-500 hover:text-blue-700 mb-4 inline-block">← Back to Repos</a>
        <?php if (!empty($repo)): ?>
            <div class="bg-white shadow-md rounded-lg p-6 mt-4">
                <h2 class="text-2xl font-bold mb-4"><?= htmlspecialchars($repo['title']) ?></h2>
                <p class="text-gray-600 mb-4"><?= htmlspecialchars($repo['desc']) ?></p>
                <a href="<?= htmlspecialchars($repo['link']) ?>" 
                   class="text-blue-500 hover:text-blue-700" 
                   target="_blank">
                    View Repository →
                </a>
            </div>
        <?php else: ?>
            <p class="text-gray-600">Repository not found.</p>
        <?php endif; ?>
    </div>
</main>

<?php require("partials/footer.php"); ?>