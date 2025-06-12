<?php require(__DIR__ . "/../partials/head.php"); ?>
<?php require(__DIR__ . "/../partials/nav.php"); ?>
<?php require(__DIR__ . "/../partials/banner.php"); ?>

<main style="background-color: #141c25;">
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8" style="background-color: #141c25;">
        <a href="/projects" class="text-blue-400 hover:text-blue-300 mb-4 inline-block">← Back to Projects</a>
        <?php if (!empty($project)): ?>
            <div class="bg-gray-800 shadow-md rounded-lg p-6 mt-4">
                <h2 class="text-2xl font-bold mb-4 text-white"><?= htmlspecialchars($project['title']) ?></h2>
                <p class="text-gray-300 mb-4"><?= htmlspecialchars($project['desc']) ?></p>
                <a href="<?= htmlspecialchars($project['link']) ?>" 
                   class="text-blue-500 hover:text-blue-700" 
                   target="_blank">
                    View Repo →
                </a>

               

                <form class="mt-6" method="POST">
                    <input type="hidden" name="_method" value="DELETE">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($project['id'], ENT_QUOTES, 'UTF-8') ?>">
                    <button class="text-sm text-red-500">Delete</button>
                </form> 
                
                <footer class="mt-6">
                    <a href="/project/edit?id=<?= htmlspecialchars($project['id'], ENT_QUOTES, 'UTF-8') ?>" class="rounded-lg bg-gray-500 px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-600">Edit</a>
                </footer>

            </div>
        <?php else: ?>
            <p class="text-gray-600">Project not found.</p>
        <?php endif; ?>
    </div>
</main>

<?php require(__DIR__ . "/../partials/footer.php"); ?>
