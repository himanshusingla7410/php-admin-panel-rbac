<?php


view("/partials/header.php");
view("/partials/nav.php");
view("/partials/layout.php");

?>


<div class="shadow-lg border border-white mt-8 p-2">
    <?php if (isset($_SESSION['_flash']['success'])) : ?>
        <div class="success fixed top-40 right-10 border border-green-800 bg-green-100 text-green-800 p-4 w-80 rounded-md z-30 shadow-lg">
            <?= $_SESSION['_flash']['success'] ?>
        </div>
    <?php endif ?>
    
    <?php if (isset($_SESSION['_flash']['failed'])) : ?>
        <div class="success fixed top-40 right-10 border border-red-800 bg-red-100 text-red-800 p-4 w-80 rounded-md z-30 shadow-lg">
            <?= $_SESSION['_flash']['failed'] ?>
        </div>
    <?php endif ?>
    <form action="/user/create" method="POST">
        <div class="space-y-12">

            <div class="border-b border-gray-900/10 pb-12">
                <h2 class="text-2xl text-center font-semibold text-gray-900">Personal Information</h2>

                <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
                    <div class="sm:col-span-2">
                        <label for="name" class="block text-sm/6 font-medium text-gray-900">Name</label>
                        <div class="mt-2">
                            <input id="name" type="text" name="name" autocomplete="given-name" class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6" required />
                        </div>
                    </div>


                    <div class="sm:col-span-3">
                        <label for="email" class="block text-sm/6 font-medium text-gray-900">Email address</label>
                        <div class="mt-2">
                            <input id="email" type="email" name="email" autocomplete="email" class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6" required />
                        </div>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="country" class="block text-sm/6 font-medium text-gray-900">Country</label>
                        <div class="mt-2">
                            <input id="country" type="country" name="country" autocomplete="country" class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6" required />
                        </div>
                    </div>
                    <div class="col-span-3">
                        <label for="address" class="block text-sm/6 font-medium text-gray-900">Address</label>
                        <div class="mt-2">
                            <input id="address" type="text" name="address" autocomplete="address" class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6" required />
                        </div>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="mobile_number" class="block text-sm/6 font-medium text-gray-900">Mobile Number</label>
                        <div class="mt-2">
                            <input id="mobile_number" type="mobile_number" name="mobile_number" autocomplete="mobile_number" class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6" required />
                        </div>
                    </div>


                    <div class="col-span-2">
                        <label for="password" class="block text-sm/6 font-medium text-gray-900">Default Password</label>
                        <div class="mt-2">
                            <input id="password" type="text" name="password" autocomplete="password" class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6" required />
                        </div>
                    </div>


                    <div class="sm:col-span-2 sm:col-start-1">
                        <label for="city" class="block text-sm/6 font-medium text-gray-900">City</label>
                        <div class="mt-2">
                            <input id="city" type="text" name="city" autocomplete="address-level2" class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6" required />
                        </div>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="state" class="block text-sm/6 font-medium text-gray-900">State / Province</label>
                        <div class="mt-2">
                            <input id="state" type="text" name="state" autocomplete="address-level1" class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6" required />
                        </div>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="country_code" class="block text-sm/6 font-medium text-gray-900"> Country code</label>
                        <div class="mt-2">
                            <input id="country_code" type="text" name="country_code" autocomplete="country_code" class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6" required />
                        </div>
                    </div>
                </div>
            </div>



            <div class="mb-6 flex items-center justify-center gap-x-6">
                <button type="submit" class="w-full rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
            </div>
    </form>

</div>













<?php
view("/partials/footer.php");
?>