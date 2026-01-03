<?php


require("resources/views/partials/header.php");
require("resources/views/partials/nav.php");

$data = [
    [
        'name' => 'Arjun',
        'id' => 1
    ],
    [
        'name' => 'Sia',
        'id' => 2
    ]
]

?>


<div class="h-full px-50 py-30  ">


    <h1 class="text-4xl font-semibold py-5">Search</h1>

    <div class="flex space-x-10">

        <div class="w-120">
            <label class="font-semibold mb-2" for="search">Search:</label>
            <div>
                <input name="_search" id="_search" type="text" class="border border-gray-200 rounded-md w-full p-2" value="" placeholder="Type to search here..">
            </div>
        </div>

        <div class="ml-30">
            <button id="_search-btn" class="border border-blue-500 p-2 px-3 rounded-md hover:bg-blue-500 text-blue-500 hover:text-white cursor-pointer">Search</button>
        </div>
    </div>
    <div id="search-cont" class="hidden h-60 w-120 border border-gray-200 mt-1 p-1 space-y-1 rounded-md overflow-y-auto">
        
    </div>






</div>

<script src="/resources/js/dashboard.js"></script>















<?php
require("resources/views/partials/footer.php");
?>