<div class="flex grid grid-cols-4 space-x-8">
    <?php foreach ($count as $key => $value) : ?>

        <div class="shadow-lg border border-white rounded-md mt-5 p-4 space-y-3">
            <p class="text-indigo-400 font-semibold text-3xl"><?= $value ?></p>
            <span class="text-gray-400 opacity-50 font-bold text-xl"><?= ucwords($key) ?></span>
        </div>

    <?php endforeach ?>
</div>