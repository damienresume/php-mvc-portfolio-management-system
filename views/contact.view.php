<?php require("partials/head.php"); ?>
<?php require("partials/nav.php"); ?>
<?php require("partials/banner.php"); ?>

<main style="background-color: #141c25;">
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8" style="background-color: #141c25;">
        <div class="relative rounded-lg overflow-hidden" style="background-color: #1a2332;">
            <div class="absolute inset-0">
                <div class="absolute inset-y-0 left-0 w-1/2 bg-gradient-to-r from-indigo-500 opacity-10"></div>
            </div>
            <div class="relative px-4 py-16 sm:px-6 sm:py-24 lg:py-32 lg:px-8">
                <h1 class="text-center text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl">
                    Get in Touch
                </h1>
                <p class="mt-6 max-w-lg mx-auto text-center text-xl text-gray-300 sm:max-w-3xl">
                    Have a question or want to work together? Send us a message and we'll get back to you as soon as possible.
                </p>
                
                <form action="/contact" method="POST" class="mt-12 max-w-xl mx-auto sm:max-w-2xl">
                    <div class="grid grid-cols-1 gap-y-6 sm:grid-cols-2 sm:gap-x-8">
                        <div class="sm:col-span-2">
                            <label for="name" class="block text-sm font-medium text-gray-300">
                                Name
                            </label>
                            <div class="mt-1">
                                <input type="text" name="name" id="name" autocomplete="name" required 
                                    class="block w-full border-gray-700 rounded-md shadow-sm py-3 px-4 bg-gray-800 text-white placeholder-gray-400 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="email" class="block text-sm font-medium text-gray-300">
                                Email
                            </label>
                            <div class="mt-1">
                                <input type="email" name="email" id="email" autocomplete="email" required
                                    class="block w-full border-gray-700 rounded-md shadow-sm py-3 px-4 bg-gray-800 text-white placeholder-gray-400 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="subject" class="block text-sm font-medium text-gray-300">
                                Subject
                            </label>
                            <div class="mt-1">
                                <input type="text" name="subject" id="subject" required
                                    class="block w-full border-gray-700 rounded-md shadow-sm py-3 px-4 bg-gray-800 text-white placeholder-gray-400 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="message" class="block text-sm font-medium text-gray-300">
                                Message
                            </label>
                            <div class="mt-1">
                                <textarea id="message" name="message" rows="4" required
                                    class="block w-full border-gray-700 rounded-md shadow-sm py-3 px-4 bg-gray-800 text-white placeholder-gray-400 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                            </div>
                        </div>
                        <div class="sm:col-span-2">
                            <button type="submit"
                                class="w-full inline-flex items-center justify-center px-6 py-3 border border-transparent rounded-md shadow-sm text-base font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Send Message
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<?php require("partials/footer.php"); ?>