<?php require(__DIR__ . "/../partials/head.php"); ?> 
<?php require(__DIR__ . "/../partials/nav.php"); ?> 
<?php require(__DIR__ . "/../partials/banner.php"); ?>

<main style="background-color: #141c25;">
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8" style="background-color: #141c25;">
        
        <?php if (isset($errors['database'])): ?>
            <div class="rounded-md bg-red-50 p-4 mb-6">
                <div class="flex">
                    <div class="text-sm text-red-700">
                        <?= $errors['database'] ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <form method="POST" action="/project">
            <input type="hidden" name="_method" value="PATCH">
            <input type="hidden" name="id" value="<?= htmlspecialchars($project['id'], ENT_QUOTES, 'UTF-8') ?>">
            <div class="space-y-12">
                <div class="border-b border-gray-600 pb-12">
                    <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
                        <div class="sm:col-span-4">
                            <label for="title" class="block text-sm font-medium text-gray-300">Title</label>
                            <div class="mt-2">
                                <input type="text" 
                                       name="title" 
                                       id="title" 
                                       value="<?= htmlspecialchars($project['title']) ?>"
                                       class="block w-full rounded-lg border <?= isset($errors['title']) ? 'border-red-300' : 'border-gray-600' ?> bg-gray-800 px-3 py-2 text-gray-100 shadow-sm placeholder:text-gray-400 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 sm:text-sm"
                                       placeholder="e.g Your title goes here">
                                <?php if (isset($errors['title'])): ?>
                                    <p class="mt-2 text-sm text-red-600"><?= $errors['title'] ?></p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="sm:col-span-4">
                            <label for="link" class="block text-sm font-medium text-gray-300">Project Link</label>
                            <div class="mt-2">
                                <input type="text" 
                                       name="link" 
                                       id="link" 
                                       value="<?= htmlspecialchars($project['link']) ?>"
                                       class="block w-full rounded-lg border <?= isset($errors['link']) ? 'border-red-300' : 'border-gray-600' ?> bg-gray-800 px-3 py-2 text-gray-100 shadow-sm placeholder:text-gray-400 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 sm:text-sm"
                                       placeholder="e.g https://github.com/your-project">
                                <?php if (isset($errors['link'])): ?>
                                    <p class="mt-2 text-sm text-red-600"><?= $errors['link'] ?></p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="col-span-full">
                            <label for="description" class="block text-sm font-medium text-gray-300">Description</label>
                            <div class="mt-2">
                                <textarea name="description" 
                                          id="description" 
                                          rows="11" 
                                          class="block w-full rounded-lg border <?= isset($errors['description']) ? 'border-red-300' : 'border-gray-600' ?> bg-gray-800 px-3 py-2 text-gray-100 shadow-sm placeholder:text-gray-400 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 sm:text-sm"><?= htmlspecialchars($project['desc']) ?></textarea>
                                <?php if (isset($errors['description'])): ?>
                                    <p class="mt-2 text-sm text-red-600"><?= $errors['description'] ?></p>
                                <?php endif; ?>
            </div>
                            <p class="mt-3 text-sm text-gray-400">Write a few sentences about your project.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-6 flex items-center justify-end gap-x-6 gap-x-4 justify-end">
                <a href="/projects" class="rounded-lg bg-gray-500 px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-600">Cancel</a>

                <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-600">Update</button>
            </div>
        </form>
    </div>
</main> 

<?php require(__DIR__ . "/../partials/footer.php"); ?>
