<?php

view("/partials/header.php");
view("/partials/nav.php");
view("/partials/layout.php");
view("/partials/secondaryNav.php");


?>

<div class="flex space-x-6 px-6 py-6">

    <!-- Left Card -->
    <div class="bg-white shadow-md rounded-lg p-6 w-64">
        <h2 class="text-lg font-semibold text-gray-800">
            User Has Active<br>Subscriptions
        </h2>
    </div>

    <!-- Right Card -->
    <div class="bg-white shadow-md rounded-lg p-6  max-w-xl">

        <!-- Balances -->
        <div class="mb-4">
            <h3 class="font-semibold text-gray-800 mb-2">Balances:</h3>

            <div class="flex flex-wrap gap-2">
                <span class="px-3 py-1 bg-teal-600 text-white rounded-md text-sm font-medium">
                    Free:0
                </span>
                <span class="px-3 py-1 bg-green-600 text-white rounded-md text-sm font-medium">
                    Paid:0
                </span>
                <span class="px-3 py-1 bg-gray-800 text-white rounded-md text-sm font-medium">
                    Blocked:0
                </span>
                <span class="px-3 py-1 bg-blue-600 text-white rounded-md text-sm font-medium">
                    Available Cash:0
                </span>
            </div>
        </div>

        <hr class="my-3">

        <!-- Strategies Today -->
        <div>
            <h3 class="font-semibold text-gray-800 mb-2">Strategies Today:</h3>

            <div class="flex flex-wrap gap-2">
                <span class="px-3 py-1 bg-green-600 text-white rounded-md text-sm font-medium">
                    Paid:0
                </span>
                <span class="px-3 py-1 bg-gray-600 text-white rounded-md text-sm font-medium">
                    Running:0
                </span>
            </div>
        </div>

    </div>

</div>

<!-- Table -->
<div class=" overflow-x-auto">
    <table class="min-w-full border-collapse">
        <thead>
            <tr class="text-left text-gray-700 border-b">
                <th class="px-4 py-2 font-medium">Sr. no</th>
                <th class="px-4 py-2 font-medium">Name</th>
                <th class="px-4 py-2 font-medium">Access Type</th>
                <th class="px-4 py-2 font-medium">Code</th>
                <th class="px-4 py-2 font-medium">Used By</th>
                <th class="px-4 py-2 font-medium">Status</th>
            </tr>
        </thead>
        <tbody>
            <!-- empty data row placeholder -->
            <tr>
                <td colspan="6" class="text-center text-gray-500 py-10">
                    No data available
                </td>
            </tr>
        </tbody>
    </table>
</div>

</div>







<script src="/resources/js/subscriptions.js"></script>








<?php
view("/partials/footer.php");
?>