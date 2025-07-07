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

               

                <!-- Action Buttons -->
                <footer class="mt-6 flex items-center justify-between">
                    <div class="flex gap-x-4">
                        <a href="/project/edit?id=<?= htmlspecialchars($project['id'], ENT_QUOTES, 'UTF-8') ?>" 
                           class="rounded-lg bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-600">
                            Edit Project
                        </a>
                    </div>
                    
                    <form method="POST" onsubmit="return confirmDelete()">
                        <input type="hidden" name="_method" value="DELETE">
                        <input type="hidden" name="id" value="<?= htmlspecialchars($project['id'], ENT_QUOTES, 'UTF-8') ?>">
                        <button type="submit" 
                                class="rounded-lg bg-red-600 px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-red-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-600 transition-colors duration-200">
                            <svg class="inline-block w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            Delete Project
                        </button>
                    </form>
                </footer>
                
                <script>
                function confirmDelete() {
                    return confirm('Are you sure you want to delete this project? This action cannot be undone.');
                }
                </script>

            </div>
        <?php else: ?>
            <p class="text-gray-600">Project not found.</p>
        <?php endif; ?>
    </div>
</main>

<?php require(__DIR__ . "/../partials/footer.php"); ?>
