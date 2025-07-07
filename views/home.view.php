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
            <!-- Hero Section -->
<div class="relative rounded-lg" style="background-color: #1a2332;">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                    <div class="text-center">
                        <h1 class="text-4xl tracking-tight font-extrabold text-white sm:text-5xl md:text-6xl">
                            <span class="block">Showcase Your Work</span>
                            <span class="block text-indigo-400">Build Your Professional Portfolio</span>
                        </h1>
                        <p class="mt-3 max-w-md mx-auto text-base text-gray-300 sm:text-lg md:mt-5 md:text-xl md:max-w-3xl">
                            Create a stunning portfolio that highlights your skills, projects, and achievements. Stand out in the digital world with a professional online presence.
                        </p>
                        <div class="mt-5 max-w-md mx-auto sm:flex sm:justify-center md:mt-8">
                            <div class="rounded-md shadow">
                                <a href="/register" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 md:py-4 md:text-lg md:px-10">
                                    Get Started
                                </a>
                            </div>
                            <div class="mt-3 rounded-md shadow sm:mt-0 sm:ml-3">
                                <a href="/examples" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-indigo-600 bg-white hover:bg-gray-50 md:py-4 md:text-lg md:px-10">
                                    View Examples
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Features Section -->
<div class="py-12 rounded-lg mt-8" style="background-color: #1a2332;">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="lg:text-center">
                        <h2 class="text-base text-indigo-400 font-semibold tracking-wide uppercase">Features</h2>
                        <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-white sm:text-4xl">
                            Everything you need to showcase your work
                        </p>
                    </div>

                    <div class="mt-10">
                        <div class="space-y-10 md:space-y-0 md:grid md:grid-cols-3 md:gap-x-8 md:gap-y-10">
                            <!-- Feature 1 -->
                            <div class="relative">
                                <div class="absolute flex items-center justify-center h-12 w-12 rounded-md bg-indigo-500 text-white">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
<p class="ml-16 text-lg leading-6 font-medium text-white">Customizable Templates</p>
                                <p class="mt-2 ml-16 text-base text-gray-300">
                                    Choose from a variety of professional templates to create your perfect portfolio.
                                </p>
                            </div>

                            <!-- Feature 2 -->
                            <div class="relative">
                                <div class="absolute flex items-center justify-center h-12 w-12 rounded-md bg-indigo-500 text-white">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122" />
                                    </svg>
                                </div>
<p class="ml-16 text-lg leading-6 font-medium text-white">Easy to Use</p>
                                <p class="mt-2 ml-16 text-base text-gray-300">
                                    Simple drag-and-drop interface to build your portfolio in minutes.
                                </p>
                            </div>

                            <!-- Feature 3 -->
                            <div class="relative">
                                <div class="absolute flex items-center justify-center h-12 w-12 rounded-md bg-indigo-500 text-white">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                    </svg>
                                </div>
<p class="ml-16 text-lg leading-6 font-medium text-white">Mobile Responsive</p>
                                <p class="mt-2 ml-16 text-base text-gray-300">
                                    Your portfolio looks great on all devices, from desktop to mobile.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CTA Section -->
<div class="rounded-lg mt-8" style="background-color: #1a2332;">
                <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:py-16 lg:px-8 lg:flex lg:items-center lg:justify-between">
                    <h2 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                        <span class="block">Ready to showcase your work?</span>
                        <span class="block text-indigo-400">Start building your portfolio today.</span>
                    </h2>
                    <div class="mt-8 flex lg:mt-0 lg:flex-shrink-0">
                        <div class="inline-flex rounded-md shadow">
                            <a href="/register" class="inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                                Create Free Portfolio
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>
    
<?php require("partials/footer.php"); ?>
