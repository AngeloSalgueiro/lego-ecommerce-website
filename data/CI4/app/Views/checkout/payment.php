<div class="bg-[#ffffff] pb-[50px] flex flex-col items-start justify-center">
    <div class="flex h-25 items-center gap-5 font-(Inter) text-[#C4C4C4] ml-10">
        <p class="hidden lg:flex hover:text-black"><a href="<?= base_url('/') ?>">Home</a></p>
        <p class="hidden lg:flex ">></p>
        <p class="hidden lg:flex hover:text-black"><a href="<?= base_url('/cart') ?>">Cart</a></p>
        <p class="hidden lg:flex ">></p>
        <p class="flex text-black font-medium"><a href="<?= base_url('/checkout') ?>">Checkout</a></p>
    </div>
    <div class="flex flex-col-reverse md:flex-row justify-center md:justify-between w-full">
        <div class="flex flex-col gap-[31px] md:pl-10">
            <div class="flex flex-row gap-[100px] justify-center md:justify-start">
                <div
                    class="flex text-[#000000] text-left font-['Poppins-SemiBold',_sans-serif] text-[32px] font-semibold justify-center items-center">
                    Paiement
                </div>
            </div>
            <form action="<?= base_url('/checkout/store-payment') ?>" method="post">
                <?= csrf_field() ?>
                <div class="flex flex-col gap-3 items-center md:items-start justify-center md:justify-start relative">
                    <div class="flex w-full h-[88px] justify-center md:justify-start">
                        <div class="flex items-start justify-between flex-col h-[80%]">
                            <h1 class="font-bold text-[13px]">Code carte bancaire *</h1>
                            <?php if (isset($user)): ?>
                                <input id="card-number" name="card-number" placeholder="0000 0000 0000 0000" type="text"
                                    value="<?= esc($user->cardNumber) ?>" maxlength="16" pattern="[0-9 ]+" required>
                            <?php else: ?>
                                <input id="card-number" name="card-number" placeholder="0000 0000 0000 0000" type="text"
                                     maxlength="16" pattern="[0-9 ]+" required>
                            <?php endif ?>
                        </div>
                    </div>
                    <div class="flex w-full h-[88px] justify-center md:justify-start">
                        <table class="flex items-start justify-between flex-col h-[80%]">
                            <thead>
                                <tr class="flex gap-3">
                                    <th>
                                        <h1 class="font-bold text-start w-30 text-[13px]">Mois d'expiration *</h1>
                                    </th>
                                    <th>
                                        <h1 class="font-bold text-start w-34 text-[13px]">Année d'expiration *</h1>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="flex gap-3">
                                    <th>
                                        <?php if (isset($user)): ?>
                                            <input class="w-30" id="expiry-month" name="expiry-month" placeholder="12"
                                                type="number" value="<?= esc($user->cardExpiryMonth) ?>" exact_length="2"
                                                min="1" max="12" required>
                                        <?php else: ?>
                                            <input class="w-30" id="expiry-month" name="expiry-month" placeholder="12"
                                                type="number" exact_length="2" min="1" max="12" required>
                                        <?php endif ?>
                                    </th>
                                    <th>
                                        <?php if (isset($user)): ?>
                                            <input class="w-34" id="expiry-year" name="expiry-year" placeholder="2026"
                                                type="number" value="<?= esc($user->cardExpiryYear) ?>" exact_length="4"
                                                min="2026" pattern="[0-9 ]+" required>
                                        <?php else: ?>
                                            <input class="w-34" id="expiry-year" name="expiry-year" placeholder="2026"
                                                type="number" exact_length="4" pattern="[0-9 ]+" min="2026" required>
                                        <?php endif ?>
                                    </th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="flex w-full h-[88px] justify-center md:justify-start">
                        <div class="flex items-start justify-between flex-col h-[80%]">
                            <h1 class="font-bold text-[13px]">CVE *</h1>
                            <input id="cve" name="cve" placeholder="000" type="text" minlength="3" maxlength="3"
                                required>
                        </div>
                    </div>

                    <div class="flex w-full h-[40px] justify-center md:justify-start">
                        <div class="flex items-center justify-between flex-row h-[80%] gap-4">
                            <input id="save" name="save" type="checkbox" value="1">
                            <label for="save">Sauvegarder informations bancaire ?</label>
                        </div>
                    </div>

                    <input type="submit"
                        class="bg-[#0156ff] rounded-full cursor-pointer flex items-center justify-center w-[200px] h-[50px] text-white transition-all duration-300 transform hover:scale-105 hover:shadow-lg hover:brightness-110"
                        value="Confirmer">
                </div>
            </form>
        </div>

        <div
            class="flex flex-col gap-12 items-center mx-auto md:mx-0 w-full mb-10 md:mb-0 shrink-0 md:w-[435px] md:pr-10">
            <div class="shrink-0 w-96 h-[74px] relative">
                <div class="border-solid border-[#0156FF] border-t-[2.5px] border-r-[0] border-b-[0] border-l-[0] w-[50%] h-[0%] absolute right-[0%] left-[50%] bottom-[72.97%] top-[27.03%]"
                    style="
          margin-top: -2.5px;
          transform-origin: 0 0;
          transform: rotate(180deg) scale(1, 1);
        "></div>
                <div class="border-solid border-[#c9cdd8]  border-t-[2.5px] border-r-[0] border-b-[0] border-l-[0] w-[50%] h-[0%] absolute right-[-50%] left-[100%] bottom-[72.97%] top-[27.03%]"
                    style="
          margin-top: -2.5px;
          transform-origin: 0 0;
          transform: rotate(-180deg) scale(1, 1);
        "></div>
                <div class="bg-[#ffffff] rounded-[50%] border-solid border-[#c9cdd8] border-[2.5px] w-[10.31%] h-[54.05%] absolute right-[9.54%] left-[80.15%] bottom-[-8.11%] top-[54.05%]"
                    style="transform-origin: 0 0; transform: rotate(-180deg) scale(1, 1)"></div>
                <div
                    class="text-[#CDCDCD] text-center font-['Poppins-Regular',_sans-serif] text-base leading-5 font-normal absolute right-[61.62%] left-[11.81%] w-[26.56%] bottom-[0%] top-[72.97%] h-[27.03%]">
                    Informations
                </div>
                <div
                    class="text-[#000000] text-center font-['Poppins-Regular',_sans-serif] text-base leading-5 font-normal absolute right-[2.91%] left-[52.3%] w-[44.79%] bottom-[0%] top-[72.97%] h-[27.03%]">
                    Résumé et payement
                </div>
                <div
                    class="text-black text-center font-['Poppins-SemiBold',_sans-serif] text-[15px] leading-6 font-semibold absolute right-[23.71%] left-[73.71%] w-[2.58%] bottom-[45.95%] top-[0%] h-[54.05%] flex items-center justify-center">
                    2
                </div>
                <div class="bg-[#ffffff] rounded-[50%] border-solid border-[#0156FF] border-[2.5px] w-[10.31%] h-[54.05%] absolute right-[59.54%] left-[30.15%] bottom-[-8.11%] top-[54.05%]"
                    style="transform-origin: 0 0; transform: rotate(-180deg) scale(1, 1)"></div>
                <div
                    class="text-black text-center font-['Poppins-SemiBold',_sans-serif] text-[20px] leading-6 font-semibold absolute right-[73.71%] left-[23.71%] w-[2.58%] bottom-[45.95%] top-[0%] h-[54.05%] flex items-center justify-center">
                    ✓
                </div>
            </div>
            <div
                class="bg-[#F2F2F7] rounded-[10px] w-[435px] md:w-full p-[25px] flex flex-col gap-[21px] items-start justify-center self-stretch shrink-0 relative">
                <div
                    class="text-[#000000] text-left font-['Poppins-SemiBold',_sans-serif] text-2xl font-semibold relative self-stretch flex items-center justify-start">
                    Résumé de la commande
                </div>
                <div
                    class="text-color-7 text-left font-['Poppins-Regular',_sans-serif] text-m font-semibold relative self-stretch flex items-center justify-start">
                    Total :
                    <?= esc(str_replace('.', '€', $total)) ?>
                </div>
                <div
                    class="text-color-7 text-left font-['Poppins-Regular',_sans-serif] text-sm font-normal relative self-stretch flex items-center justify-start">
                    <?= count($products) ?> produits dans le panier
                </div>
                <div class="flex flex-col">
                    <?php foreach ($products as $product): ?>
                        <div class="flex h-30 w-80 flex-row items-center">
                            <img class="flex w-20 h-20" src="<?= base_url($product->images[0]->path) ?>" />
                            <div class="flex flex-col justify-between h-20 w-60 px-5 pt-5">
                                <div class="flex">
                                    <?= $product->name ?>
                                </div>
                                <div class="flex flex-row w-full">
                                    <div class="flex text-[#A2A6B0]">
                                        Qté
                                        <?= $product->qty ?>
                                    </div>
                                    <div class="flex pl-5 font-bold">
                                        <?php
                                        $unitPrice = ($product->discount_id && $product->discount_value != 0.0)
                                            ? $product->getFinalPrice()
                                            : $product->price;
                                        ?>
                                        <?= esc(str_replace('.', '€', subject: $unitPrice * $product->qty)); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach ?>
                </div>
            </div>
        </div>
    </div>
</div>