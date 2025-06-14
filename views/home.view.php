<?php require("partials/head.php"); ?>
<?php require("partials/nav.php"); ?>

<main style="background-color: #141c25;">
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8" style="background-color: #141c25;">
        <!-- Display success message if any -->
        <?php if (!empty($_SESSION['success'])): ?>
            <div class="mb-6 rounded-md bg-green-50 p-4 border border-green-200">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-green-800">
                            <?= htmlspecialchars($_SESSION['success']) ?>
                        </h3>
                    </div>
                </div>
            </div>
            <?php unset($_SESSION['success']); // Clear the message after displaying ?>
        <?php endif; ?>

        <?php if ($_SESSION['logged_in'] ?? false): ?>
            <div class="text-white">
                <h1 class="text-2xl font-bold mb-4">Welcome to Your Portfolio!</h1>
                
                    <div class="bg-blue-50 border border-blue-200 rounded-md p-4 mb-6">
                        <p class="text-blue-800 text-lg">
                            Welcome, <strong><?= htmlspecialchars($_SESSION['user_first_name']) ?></strong>! 
                            We're excited to have you here.
                        </p>
                        <p class="text-blue-600 text-sm mt-1">
                            Full Name: <?= htmlspecialchars($_SESSION['user_full_name'] ?? '') ?><br>
                            Email: <?= htmlspecialchars($_SESSION['user_email'] ?? '') ?>
                        </p>
                    </div>
                
                <div class="mt-6">
                    <p class="text-gray-300 mb-4">Here you can:</p>
                    <ul class="list-disc list-inside text-gray-300 space-y-2">
                        <li>View your projects in the <a href="/projects" class="text-blue-400 hover:text-blue-300 underline">Projects</a> section</li>
                        <li>Learn more <a href="/about" class="text-blue-400 hover:text-blue-300 underline">About</a> this portfolio</li>
                        <li>Get in touch via the <a href="/contact" class="text-blue-400 hover:text-blue-300 underline">Contact</a> page</li>
                    </ul>
                </div>
            </div>
        <?php else: ?>
            <p class="text-gray-300">Now you're on the Home page.</p>
        <?php endif; ?>
    </div>
</main>
    
<?php require("partials/footer.php"); ?>
