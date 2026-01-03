<?php


view("/partials/header.php");
view("/partials/nav.php");
view("/partials/layout.php");
view("/partials/secondaryNav.php");

?>


<!-- User details -->
<div class="shadow-lg border border-white mt-8 p-2">

    <p class="text-indigo-500 text-center font-semibold p-2 text-2xl"><?= ucfirst($data['name']) ?></p>
    <hr class=" border-gray-200">
    <div class="w-full">

        <table class="w-full">
            <thead class="border-b border-gray-200">
                <tr>
                    <th class="flex justify-start font-bold p-2">User Information</th>
                </tr>

            </thead>

            <tbody>
                <tr class="flex grid grid-cols-3 space-y-20 ">
                    <td class="border-r border-gray-200 mt-2 space-y-1 ml-2">
                        <p class="flex justify-between w-3/4"> <span class="font-medium">id:</span><?= $data['id'] ?></p>
                        <p class="flex justify-between w-3/4"> <span class="font-medium">name: </span><?= $data['name'] ?></p>
                        <p class="flex justify-between w-3/4"> <span class="font-medium">email: </span><?= $data['email'] ?></p>
                        <p class="flex justify-between w-3/4"> <span class="font-medium">valid till: </span><?= $data['valid_till'] ?></p>
                        <p class="flex justify-between w-3/4"> <span class="font-medium">last login: </span><?= $data['last_login'] ?></p>
                        <p class="flex justify-between w-3/4"> <span class="font-medium">member since: </span><?= $data['member_since'] ?></p>
                        <p class="flex justify-between w-3/4"> <span class="font-medium">team id: </span><?= $data['team_id'] ?></p>
                        <p class="flex justify-between w-3/4"> <span class="font-medium">role: </span><?= $data['role'] ?></p>
                        <p class="flex justify-between w-3/4"> <span class="font-medium">timezone: </span><?= $data['timezone'] ?></p>
                        <p class="flex justify-between w-3/4"> <span class="font-medium">broker id: </span><?= $data['broker_id'] ?></p>
                        <p class="flex justify-between w-3/4"> <span class="font-medium">auto login: <button class="bg-green-500 text-white p-1 rounded-md">Switch to 0</button> </p>
                    </td>
                    <td class="border-r border-gray-200 mt-2 space-y-1 ml-2">
                        <p class="flex justify-between w-3/4"> <span class="font-medium">profile id:</span><?= $data['profile_id'] ?></p>
                        <p class="flex justify-between w-3/4"> <span class="font-medium">city:</span><?= $data['city'] ?></p>
                        <p class="flex justify-between w-3/4"> <span class="font-medium">state:</span><?= $data['state'] ?></p>
                        <p class="flex justify-between w-3/4"> <span class="font-medium">country:</span><?= $data['country'] ?></p>
                        <p class="flex justify-between w-3/4"> <span class="font-medium">country code:</span><?= $data['country_code'] ?></p>
                        <p class="flex justify-between w-3/4"> <span class="font-medium">mobile:</span><?= $data['mobile_number'] ?></p>
                        <p class="flex justify-between w-3/4"> <span class="font-medium">address:</span><?= $data['address'] ?></p>
                        <p class="flex justify-between w-3/4"> <span class="font-medium">gst no:</span><?= $data['gst_no'] ?></p>
                        <p class="flex justify-between w-3/4"> <span class="font-medium">pan no:</span><?= $data['pan_no'] ?></p>
                        <p class="flex justify-between w-3/4"> <span class="font-medium">Creator wallet INR:</span><?= $data['creator_wallet_inr'] ?></p>
                        <p class="flex justify-between w-3/4"> <span class="font-medium">Creator wallet USD:</span><?= $data['creator_wallet_usd'] ?></p>
                        <p class="flex justify-between w-3/4"> <span class="font-medium">Reference:</span><?= $data['reference'] ?></p>

                    </td>
                    <td class="mt-2 ml-2">
                        <p class="font-semibold">Active Subscriptions</p>
                        <div class="space-y-5 mt-15">
                            <div>
                                <label for="newReference">New Reference:</label>
                                <input class="border border-gray-200 p-3 rounded-md" type="newReference" name="newReference" id="newReference">
                            </div>
                            <button class="text-white bg-indigo-500 px-3 py-1 rounded-md">Request Change</button>
                        </div>
                       
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<!-- user notification settings -->
<legend class="text-3xl mt-6 mb-3">User Notification Settings</legend>
<div>
    <table class="w-full border border-gray-200">
        <thead>
            <tr>
                <th class="border border-gray-200 font-semibold ml-3 p-2">Event</th>
                <th class="border border-gray-200 font-semibold ml-3 p-2">Email</th>
                <th class="border border-gray-200 font-semibold ml-3 p-2">SMS </th>
                <th class="border border-gray-200 font-semibold ml-3 p-2">Whatsapp</th>
                <th class="border border-gray-200 font-semibold ml-3 p-2">Phone</th>
            </tr>
        </thead>
        <tbody>
            <tr class="odd:bg-white even:bg-gray-100">
                <td class="border border-gray-200 p-3 ">New Position/Errors</td>
                <td class="border border-gray-200 p-3 ">Yes</td>
                <td class="border border-gray-200 p-3 ">-</td>
                <td class="border border-gray-200 p-3 ">-</td>
                <td class="border border-gray-200 p-3 ">-</td>
            </tr>
            <tr class="odd:bg-white even:bg-gray-100">
                <td class="border border-gray-200 p-3">Subscriber Joins / Unsubscribes</td>
                <td class="border border-gray-200 p-3">Yes</td>
                <td class="border border-gray-200 p-3">-</td>
                <td class="border border-gray-200 p-3">-</td>
                <td class="border border-gray-200 p-3">-</td>
            </tr>
            <tr class="odd:bg-white even:bg-gray-100">
                <td class="border border-gray-200 p-3 ">Newsletters</td>
                <td class="border border-gray-200 p-3 ">Yes</td>
                <td class="border border-gray-200 p-3 ">-</td>
                <td class="border border-gray-200 p-3 ">-</td>
                <td class="border border-gray-200 p-3 ">-</td>
            </tr>
            <tr class="odd:bg-white even:bg-gray-100">
                <td class="border border-gray-200 p-3">Subscription Broadcast</td>
                <td class="border border-gray-200 p-3">Yes</td>
                <td class="border border-gray-200 p-3">-</td>
                <td class="border border-gray-200 p-3">-</td>
                <td class="border border-gray-200 p-3">-</td>
            </tr>
        </tbody>
    </table>
</div>
<!-- notes -->
<legend class="text-2xl mt-6">Notes</legend>
<div id="notes-cont">
    <?php if (!empty($notes)) : ?>
        <?php foreach ($notes as $note) : ?>

            <div class="border border-gray-200 rounded-md p-3 mt-2">
                <p><?= $note['note'] ?></p>
            </div>

        <?php endforeach ?>
    <?php endif  ?>
</div>
<div class="mt-2 h-full ">
    <label for="notes" class="text-lg">Add Note</label>
    <form action="/notes/create" id="notes" method="GET">
        <input type="hidden" name='user_id' id="user_id" value=<?= $data['id'] ?>>
        <input type="text" name="notes" id="notes" value="" class="border border-gray-200 p-3 rounded-md w-full" >
        <button id="addNote-btn" class="bg-indigo-500 p-1 rounded-md text-white mt-2 cursor-pointer" type="submit">Add Note</button>
    </form>
</div>












<script src="/resources/js/notes.js"></script>
<script src="/resources/js/update.js"></script>

<?php
view("/partials/footer.php");
?>