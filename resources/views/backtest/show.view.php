<?php

view("/partials/header.php");
view("/partials/nav.php");
view("/partials/layout.php");


?>





<div >
    <!-- backtest info -->
    <div>
        <div>
            <h1 class="text-4xl font-semibold mb-10">Backtest Data</h1>
        </div>
        <legend class="text-2xl">Data for backtest ID: <?= $tables[0]['data'][0]['id'] ?? ""?></legend>
        
        <div class="border border-gray-200 rounded-md mt-3 grid grid-cols-3 text-start w-full p-5 space-y-5 ">
            <div>User: <?= $tables[0]['data'][0]['id'] ?? ""?></div>
            <div>User Notes:</div>
            <div>Start Time: <?= $tables[0]['data'][0]['created_at'] ?? ""?></div>
            <div>Report Status: <?= $tables[0]['data'][0]['report_status'] ?? ""?></div>
            <div></div>
            <div ><span class="bg-indigo-500 text-white rounded-md p-1">Can Credit</span></div>
        </div>
    </div>

  
    <!-- backtest  table -->
    <?php include('resources/views/baseTable.view.php') ?>


  
</div>



<?php
view("/partials/footer.php");
?>