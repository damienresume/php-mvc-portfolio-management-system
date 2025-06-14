<?php require(__DIR__ . "/../partials/head.php"); ?> 
<?php require(__DIR__ . "/../partials/nav.php"); ?>

<main>
    <div class="flex min-h-full flex-col justify-center px-6 py-12 lg:px-8 bg-[#141c25]">
        <div class="sm:mx-auto sm:w-full sm:max-w-sm">
            <img class="mx-auto h-10 w-auto" src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=600" alt="Your Company">
            <!-- Main catchy headline for SEO and value proposition -->
            <h2 class="mt-6 text-center text-3xl font-extrabold text-white sm:text-4xl">
                Welcome Back – Let's Continue Your Journey!
            </h2>
            
            <!-- Brief, enticing description -->
            <p class="mt-2 text-lg text-white">
                Sign in to access your portfolio dashboard, manage your projects, and showcase your amazing work to the world.
            </p>

        </div>
        <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
            <form class="space-y-6" action="/session" method="POST">
                <!-- Display general login errors if any -->
                <?php if (!empty($errors['login'])): ?>
                    <div class="rounded-md bg-red-50 p-4 border border-red-200">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-red-800">
                                    <?= htmlspecialchars($errors['login']) ?>
                                </h3>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                
                <div>
                    <label for="email" class="block text-sm/6 font-medium text-[#c2c3c7]">Email address</label>
                    <div class="mt-2">
                        <input type="email" name="email" id="email" autocomplete="email" required 
                               value="<?= htmlspecialchars($sanitizedData['email'] ?? '') ?>"
                               class="block w-full rounded-md bg-[#1d2432] px-3 py-1.5 text-base text-[#c2c3c7] outline-1 -outline-offset-1 outline-<?= !empty($errors['email']) ? 'red-500' : '[#464d5b]' ?> placeholder:text-[#464d5b] focus:outline-2 focus:-outline-offset-2 focus:outline-<?= !empty($errors['email']) ? 'red-500' : '[#615ffa]' ?> sm:text-sm/6">
                    </div>
                    <?php if (!empty($errors['email'])): ?>
                        <p class="mt-2 text-sm text-red-400"><?= htmlspecialchars($errors['email']) ?></p>
                    <?php endif; ?>
                </div>
                
                <div>
                    <div class="flex items-center justify-between">
                        <label for="password" class="block text-sm/6 font-medium text-[#c2c3c7]">Password</label>
                        <div class="text-sm">
                            <a href="#" class="font-semibold text-[#615ffa] hover:text-[#524eda]">Forgot your password?</a>
                        </div>
                    </div>
                    <div class="mt-2">
                        <input type="password" name="password" id="password" autocomplete="current-password" required 
                               class="block w-full rounded-md bg-[#1d2432] px-3 py-1.5 text-base text-[#c2c3c7] outline-1 -outline-offset-1 outline-<?= !empty($errors['password']) ? 'red-500' : '[#464d5b]' ?> placeholder:text-[#464d5b] focus:outline-2 focus:-outline-offset-2 focus:outline-<?= !empty($errors['password']) ? 'red-500' : '[#615ffa]' ?> sm:text-sm/6">
                    </div>
                    <?php if (!empty($errors['password'])): ?>
                        <p class="mt-2 text-sm text-red-400"><?= htmlspecialchars($errors['password']) ?></p>
                    <?php endif; ?>
                </div>
                
                <div>
                    <button type="submit" class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-lg font-medium rounded-md text-white bg-[#615ffa] hover:bg-[#524eda] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#615ffa] transition duration-150 ease-in-out shadow-md">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <!-- Heroicon name: solid/lock-closed -->
                            <svg class="h-6 w-6 text-[#c2c3c7] group-hover:text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </span>
                        Sign In
                    </button>
                </div>
            </form>
            <p class="mt-5 text-center text-sm/6 text-[#9098a5]">Don't have an account? <a href="/register" class="font-semibold text-[#615ffa] hover:text-[#524eda]">Sign up for free</a>
            </p>
        </div>
    </div>
</main>

<?php require(__DIR__ . "/../partials/footer.php"); ?>

