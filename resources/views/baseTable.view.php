<?php foreach ($tables as $table) : ?>

    <div class="py-15">
        <legend class="text-2xl mb-3"><?= $table['title'] ?? "" ?></legend>
        <!-- show entries dropdown -->
        <!-- <div>
            <label for="show-entries">Show 
                <select class="border rounded-md" name="show-entries" id="show-entries">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                </select>
                entries
            </label>
        </div> -->

        <!-- table layout -->
        <hr class="border-gray-200">

        <table class="w-full">
            <thead>
                <tr>
                    <?php foreach ($table['theads'] as $thead) : ?>
                        <th class=" font-semibold p-2 border-b  "><?= $thead ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody id="table-body" class="border-b">

                <?php if (empty($table['data'])) : ?>
                    <tr class="bg-gray-100">
                        <td colspan="<?= count($table['theads'] ?? 0)  ?> " class="p-2 text-center"> No data available in table.</td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($table['data'] as $item) : ?>
                        <tr class="border border-gray-200 odd:bg-white even:bg-gray-100">
                            <?php foreach ($table['columns'] as $column) : ?>

                                <td class="text-center p-3"><?= $item[$column] ?></td>

                            <?php endforeach ?>

                        </tr>
                    <?php endforeach ?>
                <?php endif ?>
            </tbody>
        </table>
    </div>

<?php endforeach; ?>