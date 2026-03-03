<?php if (isset($product) && $product != null): ?>
    <div class="flex flex-col w-10/12 m-auto">
        <div class="flex h-25 items-center gap-5 font-(Inter) text-[#C4C4C4]">
            <p class="hidden lg:flex hover:text-black"><a href="<?= base_url('/') ?>">Home</a></p>
            <p class="hidden lg:flex ">></p>
            <p class="hidden lg:flex hover:text-black"><a href="<?= base_url('/store') ?>">Store</a></p>
            <p class="hidden lg:flex ">></p>
            <p class="flex hover:text-black"><a
                    href="<?= base_url('/store?category=' . urlencode(esc($product->category_name ?? 'Category'))) ?>"><?= esc($product->category_name ?? 'Category') ?></a>
            </p>
            <p class="flex">></p>
            <p class="flex text-black font-medium"><a
                    href="<?= base_url('/product' . '/' . $product->name) ?>"><?= $product->name ?></a></p>
        </div>

        <div class="flex pt-30 pb-30 gap-10 flex-col lg:flex-row">
            <div class="flex lg:w-[50%]">
                <?php if (!empty($product->images)): ?>
                    <img class="" alt="<?= esc(data: $product->name) ?>" src="<?= base_url($product->images[0]->path) ?>">
                <?php else: ?>
                    <img class="w-57 h-60" alt="<?= esc(data: $product->name) ?>">
                <?php endif ?>
            </div>

            <div class="flex lg:w-[50%] flex-col">
                <div class="flex flex-col justify-start gap-5">
                    <h1 class="flex justify-start text-[40px] font-bold"><?= esc($product->name) ?></h1>
                    <?php if (isset($reviews) && !empty($reviews)):
                        $mean = 0;
                        foreach ($reviews as $review) {
                            $mean += $review->rating;
                        }
                        $mean = round($mean / count($reviews));
                        ?>
                        <div class="flex justify-start gap-1 items-center">
                            <?php for ($i = 0; $i < $mean; $i++): ?>
                                <span class="text-yellow-400 text-2xl" data-value="1">★</span>
                            <?php endfor ?>
                            <?php for ($i = 0; $i < 5 - $mean; $i++): ?>
                                <span class="text-gray-300 text-2xl" data-value="5">★</span>
                            <?php endfor ?>
                            <a class="flex text-[20px] " href="#review">
                                <?= "(" . count($reviews) . ")" ?>
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="flex justify-start gap-1 items-center">
                            <?php for ($i = 0; $i < 5; $i++): ?>
                                <span class="text-gray-300 text-2xl" data-value="5">★</span>
                            <?php endfor ?>
                            <a class="flex text-[20px] " href="#review">
                                (0) no reviews
                            </a>
                        </div>
                    <?php endif ?>
                    <div class="flex justify-start gap-3 items-center">
                        <?php if ($product->discount_id != null && $product->discount_value != 0.0): ?>
                            <h1 class="flex text-[32px]">
                                <?= esc(number_format($product->getFinalPrice(), 2, '€', '')) ?>
                            </h1>
                            <h1 class="flex text-[24px] text-[#A0A0A0] line-through">
                                <?= esc($product->price . "€") ?>
                            </h1>
                        <?php else: ?>
                            <h1 class="flex justify-start font-medium text-[32px]">
                                <?= esc(number_format($product->price, 2, '€', '')) ?>
                            </h1>
                        <?php endif ?>
                    </div>
                    <div class="flex justify-start flex-row gap-2 items-center bg-[#F4F4F4] rounded-md p-2 w-50">
                        <img class="flex w-8 h-8" src="<?= base_url('assets/tete-lego.webp') ?>" alt="lego head">
                        <div class="flex flex-col justify-start">
                            <p class="flex justify-start text-[#C4C4C4]">Licence : </p>
                            <p class="flex justify-start"><?= esc($product->category_name ?? 'N/A') ?></p>
                        </div>
                    </div>
                    <div class="flex">
                        <p class="font-[#6C6C6C]"><?= $product->description ?></p>
                    </div>
                    <div class="flex gap-5">
                        <a href="<?= base_url("favorite/toggle" . "/" . urlencode($product->slug)) ?>"
                            class="flex bg-white hover:bg-[var(--primary)] hover:text-white border-2 border-(--primary) w-62 h-14 rounded-md text-(--primary) font-medium text-[16px] justify-center items-center transition-all duration-300 transform hover:scale-105 hover:shadow-lg">Ajouter
                            aux favoris</a>
                        <a href="<?= base_url("cart/add" . "/" . urlencode($product->slug)) ?>"
                            class="flex bg-(--primary) w-62 h-14 rounded-md text-white font-medium text-[16px] justify-center items-center transition-all duration-300 transform hover:scale-105 hover:shadow-lg hover:brightness-110"
                            type="button">Ajouter au
                            panier</a>
                    </div>

                    <div class="flex justify-start flex-row gap-6 items-center">
                        <div class="flex bg-[#F4F4F4] p-3 rounded-md">
                            <img class="flex w-8 h-8" src="<?= base_url('assets/shop.webp') ?>" alt="shop image">
                        </div>
                        <div class="flex flex-col justify-start">
                            <p class="flex justify-start text-[#C4C4C4]">En stock ? </p>
                            <?php if ($product->stock > 0): ?>
                                <p class="flex justify-start">Oui</p>
                            <?php else: ?>
                                <p class="flex justify-start">Non</p>
                            <?php endif ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="flex bg-[#FAFAFA] pt-20 pb-20" id="review">
        <div class="flex flex-col w-11/12 h-11/12 m-auto bg-white rounded-3xl">
            <div class="flex p-5 lg:pl-20 lg:pr-20 pb-20 flex-col gap-8">
                <h1 class="flex text-3xl font-medium">Avis des clients :</h1>
                <div class="flex ">
                    <div class="flex w-[100%] flex-col sm:flex-row items-center gap-8 sm:justify-between">
                        <div class="flex flex-col justify-center items-center bg-[#FAFAFA] p-8 rounded-3xl">
                            <?php if (isset($reviews) && !empty($reviews)): ?>
                                <h1 class="text-[56px]"><?= $mean ?></h1>
                                <p>out of <?= count($reviews) ?> reviews</p>
                                <div class="flex items-center space-x-1">
                                    <?php for ($i = 0; $i < $mean; $i++): ?>
                                        <span class="text-yellow-400 text-2xl" data-value="1">★</span>
                                    <?php endfor ?>
                                    <?php for ($i = 0; $i < 5 - $mean; $i++): ?>
                                        <span class="text-gray-300 text-2xl" data-value="5">★</span>
                                    <?php endfor ?>
                                </div>
                            <?php else: ?>
                                <h1 class="text-[56px]">0</h1>
                                <p>out of 0 reviews</p>
                                <div class="flex items-center space-x-1">
                                    <span class="text-gray-300 cursor-pointer text-2xl" data-value="1">★</span>
                                    <span class="text-gray-300 cursor-pointer text-2xl" data-value="2">★</span>
                                    <span class="text-gray-300 cursor-pointer text-2xl" data-value="3">★</span>
                                    <span class="text-gray-300 cursor-pointer text-2xl" data-value="4">★</span>
                                    <span class="text-gray-300 cursor-pointer text-2xl" data-value="5">★</span>
                                </div>
                            <?php endif ?>
                        </div>

                        <a href="<?= base_url("/review" . "/" . $product->slug) ?>"
                            class="flex h-10 w-40 justify-center items-center bg-(--primary) rounded-md text-white transition-all duration-300 transform hover:scale-105 hover:shadow-lg hover:brightness-110">
                            Write a Review
                        </a>
                    </div>

                </div>
                <?php if (isset($reviews) && !empty($reviews)): ?>
                    <?php foreach ($reviews as $review): ?>
                        <div class="flex bg-[#FAFAFA] rounded-md">
                            <div class="flex p-5 gap-5 w-[100%]">
                                <div class="hidden lg:flex w-15 h-15 min-w-15">
                                    <img class="" src="<?= base_url("assets/tete-lego.webp") ?>" alt="tete lego">
                                </div>

                                <div class="flex flex-col w-[100%]">
                                    <img class="flex lg:hidden w-15 h-15" src="<?= base_url("assets/tete-lego.webp") ?>"
                                        alt="tete lego">
                                    <div class="flex flex-row justify-between w-[100%]">
                                        <p class="font-bold"><?= $review->first_name . " " . $review->last_name ?></p>
                                        <p class="opacity-50"><?= date('d/m/Y', strtotime($review->created_at)) ?></p>
                                    </div>
                                    <div class="flex items-center space-x-1">
                                        <?php for ($i = 0; $i < $review->rating; $i++): ?>
                                            <span class="text-yellow-400 text-2xl" data-value="1">★</span>
                                        <?php endfor ?>
                                        <?php for ($i = 0; $i < 5 - $review->rating; $i++): ?>
                                            <span class="text-gray-300 text-2xl" data-value="5">★</span>
                                        <?php endfor ?>
                                    </div>
                                    <p class="pt-3"><?= $review->message ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach ?>
                <?php else: ?>
                    <h1 class="text-3xl">Aucun avis pour l'instant.</h1>
                <?php endif ?>
            </div>
        </div>
    </div>

    <div class="flex flex-col w-10/12 m-auto">
        <?php if (isset($products) && !empty($products)): ?>
            <div class="flex flex-col gap-10 pt-20 pb-20">
                <h1 class="flex text-3xl">Et si on en prenait plus ?</h1>
                <div class="flex flex-wrap gap-4 justify-center">
                    <?php foreach ($products as $product): ?>
                        <?= view('components/product_card', ['product' => $product]) ?>
                    <?php endforeach ?>
                </div>
            </div>
        <?php endif ?>
    </div>


<?php else: ?>
    <div class="flex justify-center items-center h-100">
        <h1 class="flex text-3xl">Product not found :/</h1>
    </div>

<?php endif ?>