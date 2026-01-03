<?php

view("/partials/header.php");
view("/partials/layout.php");


?>


<div class="flex flex-col md:flex-row items-center justify-center py-12 px-6">

    <!-- Left Image -->
    <div class="md:w-1/2 flex justify-center mb-10 md:mb-0">
        <img
            src="https://tt-admin3.tradetron.tech/img/img-404.png"
            alt="404 image"
            class="w-10/12 md:w-9/12 lg:w-8/12">
    </div>

    <!-- Right Content -->
    <div class="md:w-1/2 md:pl-12">

        <h1 class="text-4xl md:text-5xl font-extrabold text-gray-800 leading-tight">
            Oops! <br>
            <span>Page Not Found</span>
        </h1>

        <p class="text-gray-400 font-semibold text-lg mt-3">404 ERROR</p>

        <p class="text-gray-500 mt-4 max-w-md">
            The page you are looking for might have been renamed, moved or might never existed.
        </p>

        <a href= "<?= $redirect ?>"
            class="inline-block mt-7 px-6 py-3 bg-indigo-500 hover:bg-indigo-600 text-white rounded-lg shadow transition">
            Go Back
        </a>
    </div>

</div>

<?php
view("/partials/footer.php");
?>