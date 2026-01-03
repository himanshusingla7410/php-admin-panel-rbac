<?php
$fields = [
    'backtest',
    'subscriptions',
    'brokers',
    'templates',
    'deployments',
    'invoices',
    'ledger',
    'shared codes',
    'wallet'
];

function urlIs($field)
{
    $type = $_GET['type'] ?? 'profile';
    if ($field === $type) {
        return true;
    }
}

?>
<!-- secondary nav bar -->
<div class="flex justify-between border border-white shadow-lg px-2 rounded-md">
    <a href="<?= parse_url($_SERVER['REQUEST_URI'])['path'] ?>" class="font-semibold p-4 <?= urlIs('profile') == true ? 'text-indigo-500 border-b  border-indigo-500  border-b-2' :  "" ?> ">Profile</a>

    <?php foreach ($fields as $field) : ?>
        <a href="<?= parse_url($_SERVER['REQUEST_URI'])['path'] ?>?type=<?= urlencode($field) ?>" class="font-semibold p-4 <?= urlIs($field) ? 'text-indigo-500 border-b  border-indigo-500  border-b-2' : ""  ?>"><?= ucwords($field) ?></a>
    <?php endforeach; ?>

</div>