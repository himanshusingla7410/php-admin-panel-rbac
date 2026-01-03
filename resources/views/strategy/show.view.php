<?php

view("/partials/header.php");
view("/partials/nav.php");
view("/partials/layout.php");


?>





<div >
    <!-- strategy data table -->
    <div>
        <div>
            <h1 class="text-4xl font-semibold mb-10">Strategy Data</h1>
        </div>
        <legend class="text-2xl">Data for strategy ID: <?= $strategyData['id'] ?></legend>
        <button class="border border-green-600 px-1 text-green-600 hover:bg-green-600 hover:text-white rounded-md py-1">Add to TT Assistant Dashboard</button>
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

    <!-- broker and exchange  -->
    <div class="mt-15">
        <legend class="text-2xl mb-3">Broker and exchanges </legend>
        <table class="w-full">
            <thead>
                <tr>
                    <th class="p-2 text-start w-3/4 border border-gray-200 "><strong>Broker</strong></th>
                    <th class="p-2 text-start border border-gray-200"><strong>Exchange</strong></th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="p-2 text-start bg-gray-100 border border-gray-200"><?= $strategyData['broker'] ?></td>
                    <td class="p-2 text-start bg-gray-100 border border-gray-200"><?= $strategyData['exchanges'] ?></td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- yotta strategy details button -->
    <div class="mt-15">
        <button class="text-indigo-500 border border-indigo-500 hover:text-white hover:bg-indigo-500 rounded-md p-1"><strong>Yotta Live </strong>Strategy Details</button>
    </div>

    <!-- yotta server details button  -->
    <div class="mt-15">
        <legend class="text-2xl mb-3">Server Details</legend>
        <a href="/strategy/<?= $strategyData['id'] ?>/details" target="_blank"  class="border border-green-600 px-1 text-green-600 hover:bg-green-600 hover:text-white rounded-md py-1">Fetch Yotta Server Details</a>
    </div>

    <!-- notification logs and positions  table -->
    <?php include(__DIR__.'/../../views/baseTable.view.php') ?>


    <!-- extra data for strategy  -->
    <div class="py-5">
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

    <div class="mt-15">
        <button class="text-indigo-500 border border-indigo-500 hover:text-white hover:bg-indigo-500 rounded-md p-1">Notification logs</button>
    </div>

    <div class="mt-10 ">
        <button class="text-indigo-500 border border-indigo-500 hover:text-white hover:bg-indigo-500 rounded-md p-1">Debug logs</button>
    </div>

</div>



<?php
view("/partials/footer.php");
?>