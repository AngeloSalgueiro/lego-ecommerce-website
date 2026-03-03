<div class="flex flex-col w-10/12 m-auto min-h-140">
    <div class="flex h-25 items-center gap-5 font-(Inter) text-[#C4C4C4] ml-10">
        <p class="hidden lg:flex hover:text-black"><a href="<?= base_url('/') ?>">Home</a></p>
        <p class="hidden lg:flex ">></p>
        <p class="hidden lg:flex hover:text-black"><a href="<?= base_url('/account') ?>">Account</a></p>
        <p class="hidden lg:flex ">></p>
        <p class="hidden lg:flex hover:text-black"><a href="<?= base_url('/orders') ?>">Orders</a></p>
        <p class="hidden lg:flex ">></p>
        <p class="flex text-black font-medium"><a href="<?= current_url() ?>">Order</a></p>
    </div>
    <?php if (isset($products) && !empty($products)): ?>
        <div class="flex flex-col gap-10 pb-10">
            <h1 class="flex text-3xl">Produits de la commande :</h1>
            <div class="flex flex-wrap gap-4 justify-center">
                <?php foreach ($products as $product): ?>
                    <div class="flex w-[200px] min-w-[200px] bg-[#F6F6F6] rounded-xl p-3 flex flex-col justify-between gap-2">
                        <a href="<?= base_url("/product" . "/" . $product->slug) ?>">
                            <img src="<?= esc(base_url($product->images[0]->path) ?? 'https://placehold.co/150x120') ?>"
                                class="h-28 object-contain mx-auto">
                        </a>

                        <p class="text-sm font-medium text-black">
                            <?= esc($product->name) ?>
                        </p>
                        <p class="font-semibold text-black">
                            <?= esc($product->price) ?>€
                        </p>
                    </div>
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
            <h1 class="flex text-3xl justify-center">Aucun produits pour cette commande.</h1>
        </div>
    <?php endif ?>
</div>