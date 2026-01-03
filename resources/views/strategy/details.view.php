<?php

view("/partials/header.php");
view("/partials/nav.php");
view("/partials/layout.php");


?>





<div >
    <!-- strategy data table -->
    <div>
        <div>
            <h1 class="text-4xl font-semibold mb-10">Strategy Data - Server</h1>
        </div>
        <legend class="text-2xl">Data for strategy ID: <?= $strategyData['id'] ?></legend>
        <table class="w-full border border-gray-200">
            <tbody id="table-body">
                <?php foreach ($strategyData as $key => $value) : ?>
                    <tr class="border border-gray-200 odd:bg-gray-100 even:bg-white">
                        <td class="text-start px-1"><strong><?= $key ?></strong></td>
                        <?php if ($key === 'subscriber_name') : ?>
                            <td>
                                <a class="text-start px-1 border-l border-gray-200 text-indigo-500 underline" href="/user/<?= $strategyData['subscriber_id'] ?>"><?= $value ?? '-' ?></a>
                            </td>
                        <?php elseif ($key === 'strategy_template') : ?>
                            <td>
                                <a class="text-start px-1 border-l border-gray-200 text-indigo-500 underline" href="/strategyTemplate/<?= $strategyData['strategy_template_id'] ?>"><?= $value ?? '-' ?></a>
                            </td>
                        <?php else : ?>
                            <td class="text-start px-1 border-l border-gray-200"><?= $value ?? '-' ?></td>
                        <?php endif ?>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>


    <!-- notification logs and positions  table -->
    <?php include('resources/views/baseTable.view.php') ?>


    <!-- extra data for strategy  -->
    <div class="py-10">
        <legend class="text-2xl">Extra data for strategy ID: <?= $strategyData['id'] ?> </legend>
        <hr class="border-gray-200">

        <table class="w-full">

            <tbody>
                <?php if (empty($tables[2]['data'])) : ?>
                    <tr class="border border-gray-200 odd:bg-white even:bg-gray-100">
                        <td class="font-semibold ">runtime entry</td>
                        <td> </td>
                    </tr>
                    <tr class="border border-gray-200 odd:bg-white even:bg-gray-100">
                        <td class="font-semibold ">runtime repair</td>
                        <td> </td>
                    </tr>
                    <tr class="border border-gray-200 odd:bg-white even:bg-gray-100">
                        <td class="font-semibold ">pnl drawdown</td>
                        <td> </td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($tables[2]['data'] as $key => $value) : ?>
                        <?php if ($key === 'runtime_entry' || $key === 'runtime_repair' || $key === 'pnl_drawdown') : ?>
                            <tr class="border border-gray-200 odd:bg-white even:bg-gray-100">
                                <td><?= $key ?? ""  ?></td>
                                <td><?= $value ?? ""  ?></td>
                            </tr>
                        <?php endif ?>
                    <?php endforeach ?>
                <?php endif ?>

            </tbody>
        </table>
    </div>

</div>



<?php
view("/partials/footer.php");
?>