<div class="flex flex-col bg-[#F6F6F6] p-4 w-70 gap-2 rounded-md">
    <div class="flex justify-end">
        <?php if (isset($product->favorite) && $product->favorite == true): ?>
            <a href="<?= base_url("favorite/toggle" . "/" . urlencode($product->slug)) ?>" class="w-9 favorite-btn">
                <img class="heart-icon" alt="heart icon" src="<?= base_url('assets/heart-red-full.svg') ?>">
            </a>
        <?php else: ?>
            <a href="<?= base_url("favorite/toggle" . "/" . urlencode($product->slug)) ?>" class="w-9 favorite-btn">
                <img class="heart-icon" alt="heart icon" src="<?= base_url('assets/heart-regular-full.svg') ?>">
            </a>
        <?php endif ?>
    </div>
    <?php if (!empty($product->images)): ?>
        <a href="<?= base_url("product" . "/" . urlencode($product->slug)) ?>">
            <img class="w-57 h-60" alt="<?= esc($product->name) ?>" src="<?= base_url($product->images[0]->path) ?>">
        </a>
    <?php else: ?>
        <a href="<?= base_url("product" . "/" . urlencode($product->slug)) ?>">
            <img class="w-57 h-60" alt="<?= esc($product->name) ?>">
        </a>
    <?php endif ?>
    <div class="flex justify-start flex-row gap-2 items-center">
        <img class="flex w-8 h-8" src="<?= base_url('assets/tete-lego.webp') ?>" alt="lego head">
        <div class="flex flex-col justify-start">
            <p class="flex justify-start text-[#C4C4C4]">Licence : </p>
            <p class="flex justify-start">
                <?= esc($product->category_name ?? 'N/A') ?>
            </p>
        </div>

    </div>
    <div class="flex flex-col justify-center">
        <h1 class="flex justify-center text-lg">
            <?= esc($product->name) ?>
        </h1>
    </div>
    <div class="flex flex-col justify-center items-center gap-3">
        <div class="flex justify-center gap-2">
            <?php if ($product->discount_id != null && $product->discount_value != 0.0): ?>
                <h1 class="flex text-2xl">
                    <?= esc(str_replace('.', '€', $product->getFinalPrice())) ?>
                </h1>
                <h1 class="flex text-xl text-[#A0A0A0] line-through">
                    <?= esc($product->price . "€") ?>
                </h1>
            <?php else: ?>
                <h1 class="flex text-2xl">
                    <?= esc(str_replace('.', '€', $product->price)) ?>
                </h1>
            <?php endif ?>
        </div>

        <a href="<?= base_url("cart/add" . "/" . urlencode($product->slug)) ?>"
            class="flex bg-(--primary) w-[100%] h-12 rounded-md text-white justify-center items-center transition-all duration-300 transform hover:scale-105 hover:shadow-lg hover:brightness-110">Ajouter
            au
            panier</a>
    </div>
</div>