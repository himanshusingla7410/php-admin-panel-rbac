<?php if (empty($data)) : ?>
    <?= "Nothing Fond." ?>
<?php else:  ?>

    <legend class="mb-2 mt-3 text-xl">Search result for "<?= $_GET['id'] ?? 0 ?>" in <strong id="selectedOption">users</strong></legend>

    <table class="w-full border ">

        <thead class="border-b ">
            <tr>
                <?php foreach (array_keys($data[0]) as $key) : ?>
                    <?php if ($key === 'user_id') : ?>
                        <th class="border"><?= ucwords("API Token ") ?></th>
                    <?php elseif ($key === 'strategy_template_id') : ?>
                        <th class="border"></th>
                    <?php else : ?>
                        <th class="border"><?= ucwords(str_replace("_", " ", $key)) ?></th>
                    <?php endif ?>
                <?php endforeach ?>

                <th>-</th>
            </tr>
        </thead>
        <tbody class="bg-gray-100">
            <!-- User data -->
            <?php if (parse_url($_SERVER['REQUEST_URI'])['path'] === '/user/index') : ?>
                <?php foreach ($data as $item) : ?>
                    <tr class="border ">
                        <td class="border text-center"><?= $item['id'] ?></td>
                        <td class="text-center"> <a href="/user/<?= $item['id'] ?>" class=" text-indigo-500 underline "><?= $item['name']  ?></a></td>
                        <td class="border text-center"><?= $item['email'] ?></td>
                        <td class="border text-center"><?= $item['mobile_number'] ?></td>
                        <td><a href="/" class="text-indigo-500 underline">Gen Manual Invoice</a></td>
                    </tr>

                <?php endforeach; ?>
            <?php endif; ?>

            <!-- Strategy data -->
            <?php if (parse_url($_SERVER['REQUEST_URI'])['path'] === '/strategy/index') : ?>
                <?php foreach ($data as $item) : ?>

                    <tr class="border ">
                        <td class="border text-center"><a class="text-indigo-500 underline" href="/strategy/<?= $item['id'] ?> "><?= $item['id'] ?></a></td>
                        <td class="border text-center"><a class="text-indigo-500 underline" href="/strategyTemplate/<?= $item['strategy_template_id'] ?> "><?= $item['strategy_template'] ?></a></td>
                        <td class="border text-center"><a class="text-indigo-500 underline" href="/user/<?= $item['subscriber_id'] ?> "><?= $item['subscriber_id'] ?></a></td>
                        <td class="border text-center"><?= $item['broker'] ?></td>
                        <td class="border text-center"><?= $item['deployment_date'] ?></td>
                        <td class="border text-center"><?= $item['deployment_type'] ?></td>
                        <td class="border text-center"><?= $item['status'] ?></td>

                    </tr>

                <?php endforeach; ?>
            <?php endif; ?>

            <!-- Strategy template data -->
            <?php if (parse_url($_SERVER['REQUEST_URI'])['path'] === '/strategyTemplate/index') : ?>
                <?php foreach ($data as $item) : ?>

                    <tr class="border ">
                        <td class="border text-center"><?= $item['id'] ?></a></td>
                        <td class="border text-center"><a class="text-indigo-500 underline" href="/strategyTemplate/<?= $item['id'] ?> "><?= $item['name'] ?></a></td>
                        <td class="border text-center"><a class="text-indigo-500 underline" href="/user/<?= $item['user_id'] ?> "><?= $item['created_by'] ?></a></td>
                        <td class="border text-center"><button class="border border-green-500 text-green-500 hover:text-white hover:bg-green-500 p-1 rounded-md">Link Token</button></td>
                    </tr>

                <?php endforeach; ?>
            <?php endif; ?>

            <!-- Invoice data -->
            <?php if (parse_url($_SERVER['REQUEST_URI'])['path'] === '/invoice/index') : ?>
                <?php foreach ($data as $item) : ?>

                    <tr class="border ">
                        <td class="border text-center"><?= $item['id'] ?></a></td>
                        <td class="border text-center"><a class="text-indigo-500 underline" href="/user/<?= $item['user_id'] ?> "><?= $item['invoice_for'] ?></a></td>
                        <td class="border text-center"><a class="text-indigo-500 underline" href="/user/<?= $item['user_id'] ?> "><?= $item['issued_by'] ?></a></td>
                        <td class="border text-center"><?= $item['heading'] ?></a></td>
                        <td class="border text-center"><?= $item['particulars'] ?></a></td>
                        <td class="border text-center"><?= $item['date'] ?></a></td>
                        <td class="border text-center"><?= $item['amount'] ?></a></td>
                        <td class="border text-center"><?= $item['status'] ?></a></td>
                        <td class="border text-center"><?= $item['refund'] ?></a></td>
                        <td class="border text-center text-indigo-500 underline">Download</td>
                    </tr>

                <?php endforeach; ?>
            <?php endif; ?>

            <!-- Backtest data -->
            <?php if (parse_url($_SERVER['REQUEST_URI'])['path'] === '/backtest/index') : ?>
                <?php foreach ($data as $item) : ?>

                    <tr class="border ">
                        <td class="border text-center"><a class="text-indigo-500 underline" href="/backtest/<?= $item['id'] ?> "><?= $item['id'] ?></a></td>
                        <td class="border text-center"><a class="text-indigo-500 underline" href="/user/<?= $item['subscriber_id'] ?> "><?= $item['subscriber_id'] ?></a></td>
                        <td class="border text-center"><?= $item['created_at'] ?></a></td>
                    </tr>

                <?php endforeach; ?>
            <?php endif; ?>

        </tbody>

    </table>

<?php endif; ?>