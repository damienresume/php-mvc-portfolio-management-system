<?php require(__DIR__ . "/../partials/head.php"); ?>
<?php require(__DIR__ . "/../partials/nav.php"); ?>
<?php require(__DIR__ . "/../partials/banner.php"); ?>

<main>
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <a href="/projects" class="text-blue-500 hover:text-blue-700 mb-4 inline-block">← Back to Projects</a>
        <?php if (!empty($project)): ?>
            <div class="bg-white shadow-md rounded-lg p-6 mt-4">
                <h2 class="text-2xl font-bold mb-4"><?= htmlspecialchars($project['title']) ?></h2>
                <p class="text-gray-600 mb-4"><?= htmlspecialchars($project['desc']) ?></p>
                <a href="<?= htmlspecialchars($project['link']) ?>" 
                   class="text-blue-500 hover:text-blue-700" 
                   target="_blank">
                    View Repo →
                </a>

                <form class="mt-6" method="POST">
                    <input type="hidden" name="_method" value="DELETE">
                    <input type="hidden" name="id" value="<?= $project['id'] ?>">
                    <button class="text-sm text-red-500">Delete</button>
                </form>

            </div>
        <?php else: ?>
            <p class="text-gray-600">Project not found.</p>
        <?php endif; ?>
    </div>
</main>

<?php require(__DIR__ . "/../partials/footer.php"); ?>
