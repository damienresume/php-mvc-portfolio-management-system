<?php require(__DIR__ . "/../partials/head.php"); ?> 
<?php require(__DIR__ . "/../partials/nav.php"); ?>

<main>
    <div class="flex min-h-full flex-col justify-center px-6 py-12 lg:px-8 bg-[#141c25]">
        <div class="sm:mx-auto sm:w-full sm:max-w-sm">
            <img class="mx-auto h-10 w-auto" src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=600" alt="Your Company">
            <!-- Main catchy headline for SEO and value proposition -->
            <h2 class="mt-6 text-center text-3xl font-extrabold text-white sm:text-4xl">
                Your Masterpiece Awaits – Create Your Portfolio!
            </h2>
            
            <!-- Brief, enticing description -->
            <p class="mt-2 text-lg text-white">
                Ready to stand out? Upload your resume and add intro videos. Link your GitHub, GitLab, and LinkedIn to showcase your full potential and get noticed.
            </p>

        </div>
        <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
            <form class="space-y-6" action="/register" method="POST">
                <!-- Display general errors if any -->
                <?php if (!empty($errors['general'])): ?>
                    <div class="rounded-md bg-red-50 p-4 border border-red-200">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-red-800">
                                    <?= htmlspecialchars($errors['general']) ?>
                                </h3>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="first_name" class="block text-sm/6 font-medium text-[#c2c3c7]">First Name</label>
                        <div class="mt-2">
                            <input type="text" name="first_name" id="first_name" autocomplete="given-name" required 
                                   value="<?= htmlspecialchars($sanitizedData['first_name'] ?? '') ?>"
                                   class="block w-full rounded-md bg-[#1d2432] px-3 py-1.5 text-base text-[#c2c3c7] outline-1 -outline-offset-1 outline-<?= !empty($errors['first_name']) ? 'red-500' : '[#464d5b]' ?> placeholder:text-[#464d5b] focus:outline-2 focus:-outline-offset-2 focus:outline-<?= !empty($errors['first_name']) ? 'red-500' : '[#615ffa]' ?> sm:text-sm/6">
                        </div>
                        <?php if (!empty($errors['first_name'])): ?>
                            <p class="mt-2 text-sm text-red-400"><?= htmlspecialchars($errors['first_name']) ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <div>
                        <label for="last_name" class="block text-sm/6 font-medium text-[#c2c3c7]">Last Name</label>
                        <div class="mt-2">
                            <input type="text" name="last_name" id="last_name" autocomplete="family-name" required 
                                   value="<?= htmlspecialchars($sanitizedData['last_name'] ?? '') ?>"
                                   class="block w-full rounded-md bg-[#1d2432] px-3 py-1.5 text-base text-[#c2c3c7] outline-1 -outline-offset-1 outline-<?= !empty($errors['last_name']) ? 'red-500' : '[#464d5b]' ?> placeholder:text-[#464d5b] focus:outline-2 focus:-outline-offset-2 focus:outline-<?= !empty($errors['last_name']) ? 'red-500' : '[#615ffa]' ?> sm:text-sm/6">
                        </div>
                        <?php if (!empty($errors['last_name'])): ?>
                            <p class="mt-2 text-sm text-red-400"><?= htmlspecialchars($errors['last_name']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                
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
                        <!-- Removed "Forgot password?" link as it's for a login, not sign-up form -->
                    </div>
                    <div class="mt-2">
                        <input type="password" name="password" id="password" autocomplete="new-password" required 
                               class="block w-full rounded-md bg-[#1d2432] px-3 py-1.5 text-base text-[#c2c3c7] outline-1 -outline-offset-1 outline-<?= !empty($errors['password']) ? 'red-500' : '[#464d5b]' ?> placeholder:text-[#464d5b] focus:outline-2 focus:-outline-offset-2 focus:outline-<?= !empty($errors['password']) ? 'red-500' : '[#615ffa]' ?> sm:text-sm/6">
                    </div>
                    <?php if (!empty($errors['password'])): ?>
                        <p class="mt-2 text-sm text-red-400"><?= htmlspecialchars($errors['password']) ?></p>
                    <?php endif; ?>
                </div>
                <div>
                    <label for="confirm-password" class="block text-sm/6 font-medium text-[#c2c3c7]">Confirm Password</label>
                    <div class="mt-2">
                        <input type="password" name="confirm-password" id="confirm-password" autocomplete="new-password" required 
                               class="block w-full rounded-md bg-[#1d2432] px-3 py-1.5 text-base text-[#c2c3c7] outline-1 -outline-offset-1 outline-<?= !empty($errors['confirm_password']) ? 'red-500' : '[#464d5b]' ?> placeholder:text-[#464d5b] focus:outline-2 focus:-outline-offset-2 focus:outline-<?= !empty($errors['confirm_password']) ? 'red-500' : '[#615ffa]' ?> sm:text-sm/6">
                    </div>
                    <?php if (!empty($errors['confirm_password'])): ?>
                        <p class="mt-2 text-sm text-red-400"><?= htmlspecialchars($errors['confirm_password']) ?></p>
                    <?php endif; ?>
                </div>
                
                <!-- Changed the CTA from an <a> tag to a <button type="submit"> -->
                <div>
                    <button type="submit" class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-lg font-medium rounded-md text-white bg-[#615ffa] hover:bg-[#524eda] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#615ffa] transition duration-150 ease-in-out shadow-md">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <!-- Heroicon name: solid/user-add -->
                            <svg class="h-6 w-6 text-[#c2c3c7] group-hover:text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-6-10a2 2 0 012-2h4a2 2 0 012 2v4a2 2 0 01-2 2h-4a2 2 0 01-2-2V9zM5 19a2 2 0 012-2h4a2 2 0 012 2v4a2 2 0 01-2 2H7a2 2 0 01-2-2v-4z" />
                            </svg>
                        </span>
                        Sign Up For Free
                    </button>
                </div>
            </form>
            <p class="mt-5 text-center text-sm/6 text-[#9098a5]"> Already have an account? <a href="/login" class="font-semibold text-[#615ffa] hover:text-[#524eda]">Sign in here</a>
            </p>
        </div>
    </div>
</main>

<?php require(__DIR__ . "/../partials/footer.php"); ?>
