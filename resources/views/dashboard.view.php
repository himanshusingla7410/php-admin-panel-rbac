<?php


view("/partials/header.php");
view("/partials/nav.php");



?>


<div class="h-full px-50 py-30  ">
    <?php if (Session::flashIsSet('delete')) : ?>
        <?php alertSucess($_SESSION['_flash']['delete']) ?>
    <?php endif ?>

    <h1 class="text-4xl font-semibold py-5">Search</h1>

    <div class="flex space-x-10">

        <div class="w-120">
            <label class="font-semibold mb-2" for="search">Search:</label>
            <div>
                <input name="search" id="search" type="text" class="border border-gray-200 rounded-md w-full p-2" value="">
            </div>
        </div>

        <div>
            <span class="font-semibold mb-2">Search In:</span>

            <div>
                <input name="searchOption" id="StrategyTemplate" type="radio" value="strategyTemplate">
                <label for="Strategy Template">Strategy Template</label>
            </div>
            <div>
                <input name="searchOption" id="Strategy" type="radio" value="strategy">
                <label for="Strategy">Strategy</label>
            </div>
            <div>
                <input name="searchOption" id="User" type="radio" value="user">
                <label for="User">User</label>
            </div>
            <div>
                <input name="searchOption" id="Invoice" type="radio" value="invoice">
                <label for="Invoice">Invoice</label>
            </div>
            <div>
                <input name="searchOption" id="Reference" type="radio" value="reference">
                <label for="Reference">Reference</label>
            </div>
            <div>
                <input name="searchOption" id="Broker" type="radio" value="broker">
                <label for="Broker">Broker</label>
            </div>
            <div>
                <input name="searchOption" id="Bactest" type="radio" value="backtest">
                <label for="Bactest">Bactest</label>
            </div>
            <div>
                <input name="searchOption" id="Coupon" type="radio" value="coupon">
                <label for="Coupon">Coupon</label>
            </div>

        </div>

        <div class="ml-30">
            <button id="search-btn" class="border border-blue-500 p-2 px-3 rounded-md hover:bg-blue-500 text-blue-500 hover:text-white cursor-pointer">Search</button>
        </div>
    </div>

    <!-- search data table  -->


    <div id="searchData" class="w-full">

    </div>



</div>

<script src="js/dashboard.js"></script>















<?php
view("/partials/footer.php");

?>