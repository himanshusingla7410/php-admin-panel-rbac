<?php


view("/partials/header.php");
view("/partials/nav.php");

$filters = [
    [
        'title' => 'Role',
        'options' => ['user' => 'User', 'admin' => 'Admin', 'super_admin' => 'Super Admin']
    ],
    [
        'title' => 'Users',
        'options' => $users
    ],

];

$moderators = [
    ['title' => 'Moderator', 'options' => $users]
];

$permissions = ['create_p' => 'create', 'read_p' => 'read', 'update_p' => 'update', 'delete_p' => 'delete']

?>


<div class="h-full px-50 py-30  ">
    <!-- alerts -->
    <?php
        
    if (Session::flashIsSet('success')) {
        alertSucess(['message' => $_SESSION['_flash']['success']]);
    } elseif (Session::flashIsSet('failed')) {
        alertFailed(['message' => $_SESSION['_flash']['failed']]);
    }

    ?>


    <!-- moderators and role updater -->
    <div class="flex">
        <div class="  w-1/2  ">

            <?php addTable($tables) ?>

        </div>

        <div class="p-8">
            <?php if (Auth::super_admin()) : ?>
                <form action="/admin-dashboard/role/update" method='POST' id="role-update">
                    <input type="hidden" name="_method" value="PATCH">
                    <?php addSelectDropdown(['filters' => $filters, 'btn' => ['name' => 'Update', 'id' => 'role-update', 'type' => "submit", 'formId' => 'role-update']]) ?>
                </form>
            <?php endif ?>
            <form action="/admin-dashboard/add-moderator" method="POST" id="add-moderator">
                <?php addSelectDropdown(['filters' => $moderators, 'btn' => ['name' => 'Add', 'id' => 'add-moderator', 'type' => 'submit', 'formId' => 'add-moderator']]) ?>
            </form>
        </div>

    </div>

    <!-- add user form -->
    <div class="-mb-15">
        <a id="add-user-btn" class="flex justify-end text-indigo-500 font-bold cursor-pointer ">+ Add User</a>
        <div class="border rounded-md w-full p-2 hidden" id="add-user-cont">
            <form action="/admin-dashboard/add-user" method="POST" id="add-user" class="flex justify-between">
                <div>
                    <label for="email">Email:
                        <input class="border rounded-md w-100 p-2" type="text" name="email" id="email" value="" autocomplete="email" required>
                    </label>
                </div>
                <div>
                    <button type="submit" form="add-user" class="border border-indigo-400 h-10 hover:bg-indigo-400 hover:text-white px-1 rounded-md text-indigo-500 w-24 cursor-pointer">Submit</button>
                    <button id="cancel-btn" type="button" class="border border-indigo-400 bg-indigo-500 h-10 hover:bg-indigo-400  px-1 rounded-md text-white w-24 cursor-pointer">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- user details table -->
    <div>
        <?php addTable(['tables' => $table2]) ?>
    </div>

    <!-- permissions form -->
    <dialog class="rounded-md fixed top-40 left-100 w-1/2 h-80">

        <div class="form  shadow-lg border border-white mt-8 p-4">
            <form action="/admin-dashboard/edit-permissions" method="POST" id="permissions">
                <input type="hidden" name="_method" value="PATCH">
                <input type="hidden" name="_id" id="_id" value="">
                <div class="space-y-12">
                    <div class="border-b border-gray-900/10 pb-12 ">
                        <h2 class="text-2xl text-center font-semibold text-gray-900">Permissions</h2>

                        <div class="cont mt-10  gap-x-6 gap-y-4 flex">
                            <?php foreach ($permissions as $permission => $value) : ?>

                                <div class="flex items-center space-x-1 text-xl">
                                    <input id="<?= $permission ?>" type="checkbox" name="<?= $permission ?>" />
                                    <label for="<?= $permission ?>" class="block font-medium text-gray-900"><?= ucfirst($value) ?></label>
                                </div>

                            <?php endforeach ?>
                        </div>

                    </div>

                    <div class="mb-6 flex items-center justify-end gap-x-3">
                        <button type="submit" form="permissions" class="border border-indigo-400 h-10 hover:bg-indigo-400 hover:text-white px-1 rounded-md text-indigo-500 w-24 cursor-pointer">Submit</button>
                        <button id="modal-cancel-btn" type="button" class="border border-indigo-400 bg-indigo-500 h-10 hover:bg-indigo-400  px-1 rounded-md text-white w-24 cursor-pointer">Cancel</button>
                    </div>
            </form>
        </div>

    </dialog>
</div>

<script src="/js/dashboard.js"></script>















<?php
view("/partials/footer.php");
?>