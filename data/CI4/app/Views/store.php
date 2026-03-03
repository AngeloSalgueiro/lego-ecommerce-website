<?php $request = \Config\Services::request() ?>
<div class="w-screen h-48 inline-flex justify-center items-center gap-2.5">
    <img class="w-screen self-stretch" src="<?= base_url("assets/bandepromo.webp") ?>"/>
</div>
<div class="w-screen mx-auto my-8 flex flex-col items-center md:flex-row justify-between">

  <div class="flex md:hidden h-20 justify-start w-[80%] mx-auto">
    <button class="btn h-10 transition-all duration-300 transform hover:scale-105 hover:shadow-lg hover:brightness-110" id="filtersToggle">Filtrer</button>
  </div>

  <div id="dialogStore"
    class="hidden md:flex flex-col w-64 flex-shrink-0 bg-white p-4 rounded-lg shadow-sm h-fit sticky top-4">
    <h3 class="text-lg font-bold font-['Poppins'] text-center mb-4">Filtres</h3>
    <?= view('components/store_form', ['request' => $request, 'categories' => $categories]) ?>
  </div>

  <div class="flex md:mr-20 flex-col w-[70%]">
    <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6 ">
      <?php if (isset($products) && !empty($products)): ?>
        <?php foreach ($products as $product): ?>
          <div
            class="w-full min-w-[5%] max-w-40 md:max-w-70 h-auto bg-[#F6F6F6] rounded-lg shadow-sm hover:shadow-lg transition-all duration-300 transform hover:scale-105 hover:-translate-y-2 hover:brightness-90 justify-center items-center cursor-pointer">


            <a class="flex mx-auto w-full h-32 flex justify-center items-center"
              href="<?= base_url("product/" . urlencode($product->slug)) ?>">
              <?php if (!empty($product->images)): ?>
                <img class="max-w-full max-h-full object-contain" src="<?= base_url($product->images[0]->path) ?>"
                  alt="<?= esc($product->name) ?>">
              <?php else: ?>
                <img class="max-w-full max-h-full object-contain" src="https://placehold.co/180x135"
                  alt="<?= esc($product->name) ?>">
              <?php endif; ?>
            </a>

            <div class="p-3 flex flex-col items-center gap-2">
              <div class="flex items-center gap-3">
                <?php if (isset($product->count_rating)): ?>
                  <?php if ($product->count_rating > 0 && isset($product->mean_rating)): ?>
                    <?php
                    $mean_rating = (int) round($product->mean_rating);
                    $mean_rating = max(0, min(5, $mean_rating));
                    ?>
                    <div>
                      <?php for ($i = 0; $i < $mean_rating; $i++): ?>
                        <span class="text-yellow-400 text-s">★</span>
                      <?php endfor; ?>

                      <?php for ($i = 0; $i < 5 - $mean_rating; $i++): ?>
                        <span class="text-gray-300 text-s">★</span>
                      <?php endfor; ?>
                    </div>
                    <div class="text-gray-400 text-xs font-normal font-['Poppins']">
                      <?= $product->count_rating ?> avis
                    </div>
                  <?php else: ?>
                    <div class="text-gray-400 text-xs font-normal font-['Poppins']">0 avis</div>
                  <?php endif; ?>
                <?php else: ?>
                  <div class="text-gray-400 text-xs font-normal font-['Poppins']">0 avis</div>
                <?php endif; ?>
              </div>
              <div class="w-full text-center text-black text-base font-medium font-['Inter'] leading-6 truncate">
                <?= esc($product->name) ?>
              </div>
              <div class="text-stone-500 text-sm font-semibold font-['Poppins'] leading-5">
                <?php if ($product->discount_id != null && $product->discount_value != 0.0): ?>
                  <h1 class="flex text-xl">
                      <?= esc(number_format($product->getFinalPrice(), 2, '€', '')) ?>
                  </h1>
                  <h1 class="flex text-l text-[#A0A0A0] line-through">
                    <?= esc($product->price . "€") ?>
                  </h1>
                <?php else: ?>
                  <h1 class="flex text-xl">
                      <?= esc(number_format($product->price, 2, '€', '')) ?>
                  </h1>
                <?php endif ?>
              </div>
              <div class="flex justify-between items-center text-gray-400 w-full">
                <a href="<?= base_url("cart/add" . "/" . urlencode($product->slug)) ?>">
                  <img src="<?= base_url('assets/empty-cart.svg') ?>" alt="" class="w-7 min-w-7 group-hover:hidden">
                  <img src="<?= base_url('assets/filled-cart.svg') ?>" class="w-7 min-w-7 hidden group-hover:flex">
                </a>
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
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-span-full text-center text-gray-400 text-lg font-semibold font-['Poppins']">
          Aucun produit disponible.
        </div>
      <?php endif; ?>
    </div>

    <div class="flex justify-center mt-8">
      <?php if (isset($pager)): ?>
        <?= $pager->links('default', 'custom_pager') ?>
      <?php endif; ?>
    </div>
  </div>
</div>
<div class="w-screen h-56 bg-violet-50 inline-flex justify-center items-center gap-6">
  <div class="h-full inline-flex flex-col justify-between items-center gap-3 py-4">
    <img class="w-16 h-16" src="<?= base_url("assets/store1.svg") ?>" alt="Garantie Qualité" />
    <div class="flex flex-col justify-start items-center gap-3">
      <div class="text-center text-black text-lg font-bold font-['Poppins'] leading-6">Garantie Qualité</div>
      <div class="w-64 opacity-70 text-center text-black text-sm font-normal font-['Poppins'] leading-5">
        Garantie jusqu’à 3 ans sur chacune de nos briques Lego achetées en ligne sur ce site.
      </div>
    </div>
  </div>

  <div class="h-full inline-flex flex-col justify-between items-center gap-3 py-4">
    <img class="w-16 h-16" src="<?= base_url("assets/store2.svg") ?>" alt="Compte personnel" />
    <div class="flex flex-col justify-start items-center gap-3">
      <div class="text-center text-black text-lg font-bold font-['Poppins'] leading-6">Compte personnel</div>
      <div class="w-64 opacity-70 text-center text-black text-sm font-normal font-['Poppins'] leading-5">
        Avec coupons de réduction, livraison à domicile et de nombreux autres services.
      </div>
    </div>
  </div>

  <div class="h-full inline-flex flex-col justify-between items-center gap-3 py-4">
    <img class="w-16 h-16" src="<?= base_url("assets/store3.svg") ?>" alt="Réductions" />
    <div class="flex flex-col justify-start items-center gap-3">
      <div class="text-center text-black text-lg font-bold font-['Poppins'] leading-6">Réductions</div>
      <div class="w-64 opacity-70 text-center text-black text-sm font-normal font-['Poppins'] leading-5">
        Jusqu’à 70% de réduction sur nos licenses les plus connues (Ninjago, Lego City, Lego Technic...).
      </div>
    </div>
  </div>
</div>