<?php

view("/partials/header.php");
view("/partials/nav.php");
view("/partials/layout.php");


?>


<div>
    <!-- strategy template data table -->
    <div>
        <div>
            <h1 class="text-4xl font-semibold mb-10">Strategy Template Data</h1>
        </div>
        <legend class="text-2xl">Data for <?= $strategyData['name'] ?></legend>
        <table class="w-full border border-gray-200">
            <tbody id="table-body">
                <?php foreach ($strategyData as $key => $value) : ?>
                    <tr class="border border-gray-200 odd:bg-gray-100 even:bg-white">
                        <td class="text-start px-1"><strong><?= $key ?></strong></td>
                        <?php if ($key === 'user_id') : ?>
                            <td>
                                <a class="text-start px-1 border-l border-gray-200 text-indigo-500 underline" href="/user/<?= $strategyData['user_id'] ?>"><?= $value ?? '-' ?></a>
                            </td>
                        <?php else : ?>
                            <td class="text-start px-1 border-l border-gray-200"><?= $value ?? '-' ?></td>
                        <?php endif ?>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>

    <div class="mt-15">
        <legend class="text-2xl">Transfer Template:</legend>
        <p>This templates has strategies that are not archived, so it cannot be transferred.</p>
    </div>

    <div class="mt-15">
        <legend class="text-2xl">Action Conditions:</legend>
        <button class="text-indigo-500 border border-indigo-500 rounded-md hover:bg-indigo-500 hover:text-white p-2">Add/Update</button>
    </div>

    <!-- strategies  table -->
    <?php include(__DIR__.'/../baseTable.view.php') ?>



</div>



<?php
view("/partials/footer.php");
?>