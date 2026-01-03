<?php if (empty($data)) : ?>
    <tr>
        <td colspan="9" class="p-2 text-center bg-gray-100"> No data available in table.</td>
    </tr>
<?php else : ?>
    <?php foreach ($data as $item) : ?>
        <tr class="border border-gray-200 odd:bg-white even:bg-gray-100">
            <td class="text-center p-3"><?= $item['id'] ?></td>
            <td class="text-center p-3"><?= ucfirst($item['strategy_template']) ?></td>
            <td class="text-center p-3"><?= $item['broker'] ?></td>
            <td class="text-center p-3"><?= $item['deployment_date'] ?></td>
            <td class="text-center p-3"><?= $item['deployment_type'] ?></td>
            <td class="text-center p-3"><?= $item['exchanges'] ?></td>
            <td class="text-center p-3"><?= $item['status'] ?></td>
            <td class="text-center p-3"><?= $item['positions'] ?></td>
            <td class="text-center p-3"><?= $item['orders'] ?></td>
        </tr>
    <?php endforeach ?>
<?php endif ?>