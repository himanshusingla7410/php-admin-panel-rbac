<!DOCTYPE html>
<html lang="en" class="h-full bg-white ">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<style>

</style>

<body class="h-full">

    <div class="flex min-h-full flex-col justify-center px-6 py-12 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-sm">
            <h2 class="mt-10 text-center text-2xl/9 font-bold tracking-tight text-gray-90">Login in to your account</h2>
        </div>

        <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
            <form action="/" method="POST" class="space-y-6">
                <div>
                    <label for="email" class="block text-sm/6 font-medium text-gray-900 ">Email address</label>
                    <div class="mt-2">
                        <input id="email" type="email" name="email" required autocomplete="email" class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6  " />
                    </div>
                    <?php if (Session::flashIsSet('errors')) : ?>
                        <p class="text-xs text-red-500 font-semibold"><?= Session::getFlashedMessage('errors')['email'] ?? "" ?></p>
                    <?php endif ?>
                </div>

                <div>
                    <div class="flex items-center justify-between">
                        <label for="password" class="block text-sm/6 font-medium text-gray-900 ">Password</label>

                    </div>
                    <div class="mt-2">
                        <input id="password" type="password" name="password" required autocomplete="current-password" class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6  " />
                    </div>
                    <?php if (Session::flashIsSet('errors')) : ?>
                        <p class="text-xs text-red-500 font-semibold"><?= Session::getFlashedMessage('errors')['password'] ?? "" ?></p>
                    <?php endif ?>
                </div>

                <div>
                    <button id="signIn-btn" type="submit" class="flex w-full justify-center rounded-md bg-indigo-600 px-3 py-1.5 text-sm/6 font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 ">Login</button>
                </div>
            </form>

        </div>
        <p class="mt-10 text-center text-sm/6 text-gray-500">
            Not a member?
            <a href="/user/registeration" class="font-semibold text-indigo-600 hover:text-indigo-500">Register here. </a>
        </p>
    </div>

</body>

<script src="resources/js/login.js"></script>


</html>