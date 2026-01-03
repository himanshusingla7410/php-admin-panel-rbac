<div class="fixed inset-0 flex justify-between px-50 items-center py-13 align-items-center h-20 bg-white z-50">
    <div>
        <img src="/tt.png" alt="tradetron" class="w-45">
    </div>
    <div class="space-x-10">
        <?php if (Auth::admin() || Auth::super_admin()) : ?>
            <a href="/admin-dashboard" class="hover:text-indigo-500 transform transition-all ">Dashboard</a>
        <?php endif ?>


        <a href="/dashboard" class="hover:text-indigo-500 transform transition-all">Search</a>


        <span>Notify</span>
        <span>Change Log</span>

        <?php if (Auth::isAllowed(['create_p'])) : ?>
            <a href="/user/create" class="hover:text-indigo-500 transform transition-all ">Add New User</a>
        <?php endif ?>


    </div>
    <div class="flex">
        <?php if (Auth::id()) : ?>
            <?= isset($_SESSION['name']) ? ucfirst($_SESSION['name']) : "" ?> |
            <a href="/logout" class="ml-1 hover:text-indigo-500">
                Logout
            </a>
        <?php endif ?>
    </div>
</div>