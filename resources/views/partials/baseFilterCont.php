<div class="flex grid grid-cols-4 mt-5 space-x-8">
    <?php foreach ($filters as $filter) : ?>
        <div>
            <legend class="mb-3 font-semibold "><?= $filter['title'] ?? "" ?>:</legend>
            <select name="<?= $filter['title'] ?? "" ?>" id="<?= $filter['title'] ?? "" ?>" class="w-full border border-gray-200 p-2 rounded-md" required>
                <?php foreach ($filter['options'] as $key => $option) : ?>

                    <option value="<?= $key ?? $option  ?>"><?= $option ?></option>


                <?php endforeach ?>
            </select>
        </div>
    <?php endforeach ?>
    <?php if (isset($btn)) : ?>
        <button id="<?= $btn['id'] ?? 'filterSearch-btn' ?>" type="<?= $btn['type'] ?? 'button' ?>" form="<?= $btn['formId'] ?? "" ?>" class="border border-indigo-400 h-10 hover:bg-indigo-400 hover:text-white mt-9 px-1 rounded-md text-indigo-500 w-25 cursor-pointer"><?= $btn['name'] ?? 'Search' ?></button>
    <?php else : ?>
        <a id="<?= $a['id'] ?? 'filterSearch-btn' ?>" href="<?= $a['href'] ?? '/' ?>" class="flex justify-center items-center border border-indigo-400 h-10 hover:bg-indigo-400 hover:text-white mt-9 px-1 rounded-md text-indigo-500 w-25 "><?= $a['name'] ?? 'Search' ?></a>
    <?php endif ?>
</div>