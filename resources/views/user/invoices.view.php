<?php

view("/partials/header.php");
view("/partials/nav.php");
view("/partials/layout.php");
view("/partials/secondaryNav.php");


$filters = [
    [
        'title' => 'Type',
        'options' => ['All'=>'All', 'TT invoice'=>'TT invoice', 'Strategy invoice'=>'Strategy invoice', 'Variable Fee'=>'Variable Fee', 'Service Fee'=>'Service Fee']
    ],
    [
        'title' => 'Status',
        'options' => ['All'=>'All', 'Paid'=>'Paid', 'Pending'=>'Pending']
    ],

]

?>


<!-- templates  summary -->
<div class="flex grid grid-cols-4 space-x-8">
    <?php foreach ($count as $key => $value) : ?>

        <div class="shadow-lg border border-white rounded-md mt-5 p-4 space-y-3">
            <p class="text-indigo-400 font-semibold text-3xl"><?= $value ?></p>
            <span class="text-gray-400 opacity-50 font-bold text-xl"><?= ucwords($key) ?></span>
        </div>

    <?php endforeach ?>
</div>

<!-- templates filters container  -->
<?php include(__DIR__.'/../../views/partials/baseFilterCont.php') ?>

<!-- templates data table -->
<?php include(__DIR__.'/../../views/baseTable.view.php') ?>








<script src="/js/subscriptions.js"></script>








<?php
view("/partials/footer.php");
?>