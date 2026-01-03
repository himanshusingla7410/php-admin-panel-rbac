<?php

view("/partials/header.php");
view("/partials/nav.php");
view("/partials/layout.php");
view("/partials/secondaryNav.php");


?>

<div class="w-full px-6 py-4">

    <!-- Tabs -->
    <div class="flex space-x-6 border-b pb-2">
        <button class="px-4 py-1 bg-blue-600 text-white rounded-md font-medium">
            Strategies Shared By User
        </button>
        <button class="px-4 py-1 text-gray-700 font-medium hover:text-blue-600">
            Strategies Shared With User
        </button>
        <button class="px-4 py-1 text-gray-700 font-medium hover:text-blue-600">
            Brokers Shared By User
        </button>
        <button class="px-4 py-1 text-gray-700 font-medium hover:text-blue-600">
            Brokers Shared With User
        </button>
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