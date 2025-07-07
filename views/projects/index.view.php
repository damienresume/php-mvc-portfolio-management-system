<?php require(__DIR__ . "/../partials/head.php"); ?>
<?php require(__DIR__ . "/../partials/nav.php"); ?>
<?php require(__DIR__ . "/../partials/banner.php"); ?>

<main style="background-color: #141c25;">
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8" style="background-color: #141c25;">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="rounded-md bg-green-50 p-4 mb-6">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <!-- Heroicon name: mini/check-circle -->
                        <svg class="h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-green-800">
                            <?= htmlspecialchars($_SESSION['success']) ?>
                        </p>
                    </div>
                </div>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <div class="bg-gray-800 shadow overflow-hidden sm:rounded-md">
            <ul role="list" class="divide-y divide-gray-600">
                        <?php foreach ($projects as $project): ?>
                <li>
                    <a href="/project?id=<?= $project['id'] ?>" class="block hover:bg-gray-700">
                        <div class="px-4 py-4 sm:px-6">
                            <div class="flex items-center justify-between">
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-base font-medium text-indigo-400 truncate">
                                        <?= htmlspecialchars($project['title']) ?>
                                    </h3>
                                    <p class="mt-1 text-sm text-gray-300 line-clamp-2">
                                        <?= htmlspecialchars($project['desc']) ?>
                                    </p>
                                    <div class="mt-2 flex items-center text-sm text-gray-400">
                                        <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M6.28 5.22a.75.75 0 010 1.06L2.56 10l3.72 3.72a.75.75 0 01-1.06 1.06L.97 10.53a.75.75 0 010-1.06l4.25-4.25a.75.75 0 011.06 0zm7.44 0a.75.75 0 011.06 0l4.25 4.25a.75.75 0 010 1.06l-4.25 4.25a.75.75 0 01-1.06-1.06L17.44 10l-3.72-3.72a.75.75 0 010-1.06zM11.377 2.011a.75.75 0 01.612.867l-2.5 14.5a.75.75 0 01-1.478-.255l2.5-14.5a.75.75 0 01.866-.612z" clip-rule="evenodd" />
                                        </svg>
                                        <a href="<?= htmlspecialchars($project['link']) ?>" 
                                           class="text-indigo-600 hover:text-indigo-900"
                                           target="_blank">
                                            View Project
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </li>
            <?php endforeach; ?>
            </ul>
        </div>
        
        <div class="mt-6">
            <a href="/projects/create" 
               class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Add Project
            </a>
        </div>
    </div>
</main>

<?php require(__DIR__ . "/../partials/footer.php"); ?>
