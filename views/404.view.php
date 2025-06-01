<?php require("partials/head.php"); ?>
<?php require("partials/nav.php"); ?>
<?php require("partials/banner.php"); ?>

<main>
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">404 - Page Not Found</h2>
            <p class="mt-4 text-lg leading-6 text-gray-600">
                The page you're looking for doesn't exist or has been moved.
            </p>
            <div class="mt-10">
                <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
                    <a href="/" class="block bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow">
                        <h3 class="text-xl font-semibold text-gray-900">Home</h3>
                        <p class="mt-2 text-gray-600">Return to the homepage</p>
                    </a>
                    
                    <a href="/about" class="block bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow">
                        <h3 class="text-xl font-semibold text-gray-900">About</h3>
                        <p class="mt-2 text-gray-600">Learn more about us</p>
                    </a>
                    
                    <a href="/repo" class="block bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow">
                        <h3 class="text-xl font-semibold text-gray-900">Repositories</h3>
                        <p class="mt-2 text-gray-600">View our projects</p>
                    </a>
                    
                    <a href="/contact" class="block bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow">
                        <h3 class="text-xl font-semibold text-gray-900">Contact</h3>
                        <p class="mt-2 text-gray-600">Get in touch with us</p>
                    </a>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require("partials/footer.php"); ?>

