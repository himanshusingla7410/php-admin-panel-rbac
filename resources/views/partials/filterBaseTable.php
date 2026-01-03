<?php if (empty($data)) : ?>
    <tr class="bg-gray-100">
        <td colspan="<?= count($columns)  ?>" class="p-2 text-center"> No data available in table.</td>
    </tr>
<?php else : ?>
    <?php foreach ($data as $item) : ?>
        <tr class="border border-gray-200 odd:bg-white even:bg-gray-100">
            <?php foreach ($columns as $column) : ?>
                <?php if ($column === 'strategy_template' || $column === 'name') : ?>
                    <td class="text-center p-3"><?= isset($item['strategy_template']) ? ucfirst($item['strategy_template']) : $item['name'] ?>
                        <?php if (isset($item['stock_bag']) && $item['stock_bag'] === 'yes') : ?>
                            <sup class="bg-indigo-400 font-semibold px-0.5 rounded-md text-white text-xs">stock bag</sup>
                        <?php endif ?>
                    </td>
                <?php else : ?>
                    <td class="text-center p-3"><?= $item[$column] ?></td>
                <?php endif ?>

            <?php endforeach ?>
        </tr>
    <?php endforeach ?>
<?php endif ?>