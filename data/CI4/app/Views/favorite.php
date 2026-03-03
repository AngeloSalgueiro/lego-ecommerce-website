<div class="flex flex-col w-10/12 m-auto min-h-140">
    <?php if (isset($products) && !empty($products)): ?>
        <div class="flex flex-col gap-10 pt-20 pb-10">
            <h1 class="flex text-3xl">Vos favoris :</h1>
            <div class="flex flex-wrap gap-4 justify-center">
                <?php foreach ($products as $product): ?>
                    <?= view('components/product_card', ['product' => $product]) ?>
                <?php endforeach ?>
            </div>
        </div>
        <div class="mb-20 flex justify-center">
            <?php if (isset($pager)): ?>
                <?= $pager->links('default', 'custom_pager') ?>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="flex flex-col min-h-140 justify-center items-center">
            <h1 class="flex text-3xl justify-center">Aucun favoris.</h1>
        </div>
    <?php endif ?>
</div>