<?php $total = 0 ?>
<div class="flex flex-col lg:flex-row w-48/50 m-auto mt-12">
    <div class="flex flex-col w-[100%] lg:w-[70%]">
        <div class="flex h-13 items-start gap-5 font-(Inter) text-[#C4C4C4]">
            <p class="hidden lg:flex hover:text-black"><a href="<?= base_url('/') ?>">Home</a></p>
            <p class="hidden lg:flex ">></p>
            <p class="flex text-black font-medium"><a href="<?= base_url('/cart') ?>">Shopping cart </a></p>
        </div>
        <h1 class="flex text-3xl font-bold text-[32px] h-15">Shopping cart</h1>
        <?php if (isset($products) && !empty($products)): ?>
            <table>
                <thead>
                    <tr class="flex justify-start border-b-1 border-[#CACDD8] h-10">
                        <th class="flex w-[50%]">Item</th>
                        <th class="flex w-1/6">Price</th>
                        <th class="flex w-1/6">Quantity</th>
                        <th class="flex w-1/7">Subtotal</th>
                    </tr>
                </thead>
                <?php foreach ($products as $product): ?>
                    <tbody>
                        <tr class="flex justify-start border-b-1 h-40 border-[#CACDD8] items-center">
                            <th class="flex w-[50%] h-30 gap-4">
                                <?php if (!empty($product->images)): ?>
                                    <a href="<?= base_url("product" . "/" . urlencode($product->slug)) ?>">
                                        <img class="h-30" alt="<?= esc(data: $product->name) ?>"
                                            src="<?= base_url($product->images[0]->path) ?>">
                                    </a>
                                <?php else: ?>
                                    <a href="<?= base_url("product" . "/" . urlencode($product->slug)) ?>">
                                        <img class="h-30" alt="<?= esc(count($product->images)) ?>">
                                    </a>
                                <?php endif ?>
                                <p class="flex w-[100%] font-regular text-[14px] text-justify">
                                    <?= $product->name ?>
                                </p>
                            </th>
                            <th class="flex w-1/6 text-[16px] h-30 items-center gap-2">
                                <?php if ($product->discount_id != null && $product->discount_value != 0.0): ?>
                                    <h1>
                                        <?= esc(str_replace('.', '€', $product->getFinalPrice())) ?>
                                    </h1>
                                    <h1 class="text-[#A0A0A0] line-through">
                                        <?= esc($product->price . "€") ?>
                                    </h1>
                                <?php else: ?>
                                    <?= $product->price . "€" ?>
                                <?php endif ?>

                            </th>
                            <th class="flex w-1/6 text-[16px] h-30 items-center">
                                <?php if ($product->stock != 0): ?>
                                    <form class="qtyForm" action="/cart/update/<?= urlencode($product->slug) ?>" method="post">
                                        <?= csrf_field() ?>
                                        <input type="number" name="quantity" min="1" max="99" value="<?= $product->qty ?>">
                                    </form>
                                <?php else: ?>
                                    Out of stock.
                                <?php endif ?>
                            </th>
                            <th class="flex w-1/7 text-[16px] h-30 items-center justify-between">
                                <?php
                                if ($product->stock != 0):
                                    $unitPrice = ($product->discount_id && $product->discount_value != 0.0)
                                        ? $product->getFinalPrice()
                                        : $product->price;

                                    $total += $unitPrice * $product->qty;

                                    ?>
                                    <?= $unitPrice * $product->qty . "€" ?>
                                <?php else: ?>
                                    0€
                                <?php endif ?>
                                <a class="w-9 " href="<?= base_url("cart/delete/" . urlencode($product->slug)) ?>">
                                    <img src="<?= base_url("assets/black-cross.svg") ?>" alt="">
                                </a>
                            </th>
                        </tr>
                    </tbody>
                <?php endforeach; ?>
            </table>
            <div class="flex justify-start h-20 items-center">
                <a href="<?= base_url("cart/clear") ?>"
                    class="flex bg-black font-bold text-white h-10 items-center justify-center w-50 rounded-3xl transition-all duration-300 transform hover:scale-105 hover:shadow-lg hover:brightness-110">
                    Clear shopping cart
                </a>
                <div class="flex justify-center items-center w-full">
                    <?php if (isset($pager)): ?>
                        <?= $pager->links('default', 'custom_pager') ?>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="flex flex-col h-100 justify-center">
                <h1 class="text-3xl">Cart empty.</h1>
            </div>
        <?php endif ?>
    </div>
    <div class="flex w-[50%] m-auto lg:w-[30%] lg:m-0 h-full min-w-100 sticky top-10">
        <div class="flex flex-col w-[90%] h-[95%] m-auto bg-[#F2F2F7] p-5 rounded-xl gap-5">
            <h1 class="text-3xl font-bold">Summary</h1>
            <h2 class="text-2xl">Estimate Shipping and Tax</h2>
            <div class="flex flex-col gap-5 border-t-1 border-[#CACDD8] pt-5">
                <div class="flex flex-row justify-between w-[100%] font-semibold">
                    <p>Subtotal</p>
                    <p><?php echo $total . "€"; ?></p>
                </div>
                <div class="flex flex-row justify-between w-[100%] font-semibold">
                    <p>Tax</p>
                    <p><?= round($total * 0.20, 2) . "€" ?></p>
                </div>
                <div class="flex flex-row justify-between w-[100%] font-semibold">
                    <p>Order total</p>
                    <h1 class="text-[18px]"><?= round($total * 0.20, 2) + $total . "€" ?></h1>
                </div>
                <a href="<?= base_url('/checkout') ?>"
                    class="flex bg-[#0156FF] text-white font-bold justify-center items-center h-12 rounded-full transition-all duration-300 transform hover:scale-105 hover:shadow-lg hover:brightness-110">Proceed
                    to Checkout</a>
            </div>
        </div>
    </div>
</div>