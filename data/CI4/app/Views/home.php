<div class="flex justify-center flex-col bg-orange-200">
    <div class="flex flex-col mt-10 mb-20 gap-20">
        <div
            class="w-11/12 mx-auto p-5 mt-5 py-12 bg-gradient-to-b from-red-500 to-red-800 rounded-[10px] shadow-[0px_10px_10px_0px_rgba(0,0,0,0.50)] inline-flex justify-center items-center gap-2.5">
            <div class="text-center justify-start text-white text-6xl font-black font-['Inter'] leading-[48px]">
                PROMOTIONS !</div>
        </div>
    </div>
    <div class="flex flex-col mt-10 mb-20 gap-20">
        <img class="w-screen self-stretch" src="<?= base_url("assets/promocity.webp") ?>"/>
    </div>
    <div class="relative w-screen py-6 carousel-container">

        <button class="btn-left absolute h-full left-2 top-1/2 -translate-y-1/2 z-10 bg-white rounded-xl w-10 h-10 shadow flex items-center justify-center transition-all duration-300 transform hover:scale-110 hover:shadow-xl">
            ◀
        </button>
        <div class="carousel flex gap-4 overflow-x-hidden scroll-smooth px-14 py-6">

            <?php foreach ($productscity as $product): ?>
                    <div class="flex w-[200px] min-w-[200px] bg-white rounded-xl p-3 flex flex-col justify-between gap-2 transition-all duration-300 transform hover:scale-105 hover:-translate-y-2 hover:shadow-lg hover:brightness-90 cursor-pointer">

                        <a href="<?= base_url("/product" . "/" . $product->slug) ?>">
                            <img src="<?= esc($product->images[0]->path ?? 'https://placehold.co/150x120') ?>"
                                class="h-28 object-contain mx-auto">
                        </a>

                        <p class="text-sm font-medium text-black">
                            <?= esc($product->name) ?>
                        </p>

                        <?php if ($product->discount_id != null && $product->discount_value != 0.0): ?>
                            <div class="flex flex-col">
                                <p class="font-semibold text-black">
                                    <?= esc(number_format($product->getFinalPrice(), 2, '€', '')) ?>
                                </p>
                                <p class="text-xs text-[#A0A0A0] line-through">
                                    <?= esc($product->price) ?>€
                                </p>
                            </div>
                        <?php else: ?>
                            <p class="font-semibold text-black">
                                <?= esc($product->price) ?>€
                            </p>
                        <?php endif; ?>
                    </div>
            <?php endforeach; ?>

        </div>

        <button class="btn-right absolute h-full right-2 top-1/2 -translate-y-1/2 z-10 bg-white rounded-xl w-10 h-10 shadow flex items-center justify-center transition-all duration-300 transform hover:scale-110 hover:shadow-xl">
            ▶
        </button>
    </div>
    <div class="flex flex-col mt-10 mb-20 gap-20">
        <img class="w-screen self-stretch" src="<?= base_url("assets/promoespace.webp") ?>"/>
    </div>
    <div class="carousel-container relative w-screen py-6 mb-10">

        <button class="btn-left absolute h-full left-2 top-1/2 -translate-y-1/2 z-10 bg-white rounded-xl w-10 h-10 shadow flex items-center justify-center transition-all duration-300 transform hover:scale-110 hover:shadow-xl">
            ◀
        </button>
        <div class="carousel flex gap-4 overflow-x-hidden scroll-smooth px-14 py-6">

            <?php foreach ($productsespace as $product): ?>
                <div class="flex w-[200px] min-w-[200px] bg-white rounded-xl p-3 flex flex-col justify-between gap-2 transition-all duration-300 transform hover:scale-105 hover:-translate-y-2 hover:shadow-lg hover:brightness-90 cursor-pointer">

                    <a href="<?= base_url("/product" . "/" . $product->slug) ?>">
                        <img src="<?= esc($product->images[0]->path ?? 'https://placehold.co/150x120') ?>"
                            class="h-28 object-contain mx-auto">
                    </a>

                    <p class="text-sm font-medium text-black">
                        <?= esc($product->name) ?>
                    </p>

                    <?php if ($product->discount_id != null && $product->discount_value != 0.0): ?>
                        <div class="flex flex-col">
                            <p class="font-semibold text-black">
                                <?= esc(number_format($product->getFinalPrice(), 2, '€', '')) ?>
                            </p>
                            <p class="text-xs text-[#A0A0A0] line-through">
                                <?= esc($product->price) ?>€
                            </p>
                        </div>
                    <?php else: ?>
                        <p class="font-semibold text-black">
                            <?= esc($product->price) ?>€
                        </p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

        </div>

        <button class="btn-right absolute h-full right-2 top-1/2 -translate-y-1/2 z-10 bg-white rounded-xl w-10 h-10 shadow flex items-center justify-center transition-all duration-300 transform hover:scale-110 hover:shadow-xl">
            ▶
        </button>
    </div>
</div>
<div class="flex justify-center flex-col bg-white">
    <div class="flex flex-col mt-10 mb-10 gap-20">
        <div class="flex justify-center text-black text-[36px] font-black h-15">
            <h1>Les oeuvres de nos passionnés</h1>
        </div>
    </div>
    <div class="flex justify-start mb-20 w-11/12 mx-auto p-5 items-end">
        <div class="flex flex-col justify-end h-full">
            <img src="<?= base_url('assets/oeuvre2.webp') ?>" class="max-h-[250px] object-contain">
            <img src="<?= base_url('assets/oeuvre3.webp') ?>" class="max-h-[250px] object-contain">
        </div>
        <div class="flex justify-end h-full">
            <img src="<?= base_url('assets/oeuvre1.webp') ?>" class="max-h-[500px] object-contain">
        </div>
    </div>
    <div class="flex flex-col mb-20 gap-20">
        <div
            class="w-11/12 mx-auto p-5 mt-5 py-12 bg-gradient-to-b from-blue-500 to-blue-800 rounded-[10px] shadow-[0px_10px_10px_0px_rgba(0,0,0,0.50)] inline-flex justify-center items-center gap-2.5">
            <div class="text-center justify-start text-white text-6xl font-black font-['Inter'] leading-[48px]">Nos
                Licences</div>
        </div>
    </div>
    <div class="">
        <div class="grid grid-cols-4 mb-10">
            <div class="flex flex-col justify-center bg-gray-200 h-full w-50 rounded-[10px] ml-20">
                <img src="<?= base_url('assets/ninjago.webp') ?>">
            </div>
            <div class="carousel-container relative w-full py-6 mb-10 col-span-3 ">

                <button class="btn-left absolute h-full left-2 top-1/2 -translate-y-1/2 z-10 bg-gray-200 rounded-xl w-10 h-10 shadow flex items-center justify-center transition-all duration-300 transform hover:scale-110 hover:shadow-xl">
                    ◀
                </button>
                <div class="carousel flex gap-4 overflow-x-hidden scroll-smooth px-14 py-6">

                    <?php foreach ($productsninjago as $product): ?>
                        <div class="flex w-[200px] min-w-[200px] bg-gray-200 rounded-xl p-3 flex flex-col justify-between gap-2 transition-all duration-300 transform hover:scale-105 hover:-translate-y-2 hover:shadow-lg hover:brightness-90 cursor-pointer">
                            <a href="<?= base_url("/product" . "/" . $product->slug) ?>">
                                <img src="<?= esc($product->images[0]->path ?? 'https://placehold.co/150x120') ?>"
                                    class="h-28 object-contain mx-auto">
                            </a>

                            <p class="text-sm font-medium text-black">
                                <?= esc($product->name) ?>
                            </p>

                            <?php if ($product->discount_id != null && $product->discount_value != 0.0): ?>
                                <div class="flex flex-col">
                                    <p class="font-semibold text-black">
                                        <?= esc(number_format($product->getFinalPrice(), 2, '€', '')) ?>
                                    </p>
                                    <p class="text-xs text-[#A0A0A0] line-through">
                                        <?= esc($product->price) ?>€
                                    </p>
                                </div>
                            <?php else: ?>
                                <p class="font-semibold text-black">
                                    <?= esc($product->price) ?>€
                                </p>
                            <?php endif; ?>

                        </div>
                    <?php endforeach; ?>

                </div>

                <button class="btn-right absolute h-full right-2 top-1/2 -translate-y-1/2 z-10 bg-gray-200 rounded-xl w-10 h-10 shadow flex items-center justify-center transition-all duration-300 transform hover:scale-110 hover:shadow-xl">
                    ▶
                </button>
            </div>
        </div>
        <div class="">
        <div class="grid grid-cols-4 mb-10">
            <div class="flex flex-col justify-center bg-gray-200 h-full w-50 rounded-[10px] ml-20">
                <img src="<?= base_url('assets/disney.webp') ?>">
            </div>
            <div class="carousel-container relative w-full py-6 mb-10 col-span-3 ">

                <button class="btn-left absolute h-full left-2 top-1/2 -translate-y-1/2 z-10 bg-gray-200 rounded-xl w-10 h-10 shadow flex items-center justify-center transition-all duration-300 transform hover:scale-110 hover:shadow-xl">
                    ◀
                </button>
                <div class="carousel flex gap-4 overflow-x-hidden scroll-smooth px-14 py-6">

                    <?php foreach ($productsdisney as $product): ?>
                        <div class="flex w-[200px] min-w-[200px] bg-gray-200 rounded-xl p-3 flex flex-col justify-between gap-2 transition-all duration-300 transform hover:scale-105 hover:-translate-y-2 hover:shadow-lg hover:brightness-90 cursor-pointer">
                            <a href="<?= base_url("/product" . "/" . $product->slug) ?>">
                                <img src="<?= esc($product->images[0]->path ?? 'https://placehold.co/150x120') ?>"
                                    class="h-28 object-contain mx-auto">
                            </a>

                            <p class="text-sm font-medium text-black">
                                <?= esc($product->name) ?>
                            </p>

                            <?php if ($product->discount_id != null && $product->discount_value != 0.0): ?>
                                <div class="flex flex-col">
                                    <p class="font-semibold text-black">
                                        <?= esc(number_format($product->getFinalPrice(), 2, '€', '')) ?>
                                    </p>
                                    <p class="text-xs text-[#A0A0A0] line-through">
                                        <?= esc($product->price) ?>€
                                    </p>
                                </div>
                            <?php else: ?>
                            <p class="font-semibold text-black">
                                <?= esc($product->price) ?>€
                            </p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>

                </div>

                <button class="btn-right absolute h-full right-2 top-1/2 -translate-y-1/2 z-10 bg-gray-200 rounded-xl w-10 h-10 shadow flex items-center justify-center transition-all duration-300 transform hover:scale-110 hover:shadow-xl">
                    ▶
                </button>
            </div>
        </div>
    </div>
    <div class="">
        <div class="grid grid-cols-4 mb-10">
            <div class="flex flex-col justify-center bg-gray-200 h-full w-50 rounded-[10px] ml-20">
                <img src="<?= base_url('assets/friends.webp') ?>">
            </div>
            <div class="carousel-container relative w-full py-6 mb-10 col-span-3 ">

                <button class="btn-left absolute h-full left-2 top-1/2 -translate-y-1/2 z-10 bg-gray-200 rounded-xl w-10 h-10 shadow flex items-center justify-center transition-all duration-300 transform hover:scale-110 hover:shadow-xl">
                    ◀
                </button>
                <div class="carousel flex gap-4 overflow-x-hidden scroll-smooth px-14 py-6">

                    <?php foreach ($productsfriends as $product): ?>
                        <div class="flex w-[200px] min-w-[200px] bg-gray-200 rounded-xl p-3 flex flex-col justify-between gap-2 transition-all duration-300 transform hover:scale-105 hover:-translate-y-2 hover:shadow-lg hover:brightness-90 cursor-pointer">
                            <a href="<?= base_url("/product" . "/" . $product->slug) ?>">
                                <img src="<?= esc($product->images[0]->path ?? 'https://placehold.co/150x120') ?>"
                                    class="h-28 object-contain mx-auto">
                            </a>

                            <p class="text-sm font-medium text-black">
                                <?= esc($product->name) ?>
                            </p>

                            <?php if ($product->discount_id != null && $product->discount_value != 0.0): ?>
                                <div class="flex flex-col">
                                    <p class="font-semibold text-black">
                                        <?= esc(number_format($product->getFinalPrice(), 2, '€', '')) ?>
                                    </p>
                                    <p class="text-xs text-[#A0A0A0] line-through">
                                        <?= esc($product->price) ?>€
                                    </p>
                                </div>
                            <?php else: ?>
                            <p class="font-semibold text-black">
                                <?= esc($product->price) ?>€
                            </p>
                            <?php endif; ?>

                        </div>
                    <?php endforeach; ?>

                </div>

                <button class="btn-right absolute h-full right-2 top-1/2 -translate-y-1/2 z-10 bg-gray-200 rounded-xl w-10 h-10 shadow flex items-center justify-center transition-all duration-300 transform hover:scale-110 hover:shadow-xl">
                    ▶
                </button>
            </div>
        </div>
    <div class="flex flex-col mb-20 gap-20">
        <div class="w-11/12 mx-auto p-5 bg-red-500 rounded-[10px] shadow-[0px_10px_10px_0px_rgba(0,0,0,0.50)] inline-flex justify-center items-center">
            <div class="text-center justify-start text-white text-xl font-black font-['Inter'] leading-[48px]">
                <a href="<?= base_url("store") ?>">Voir plus</a>
            </div>
        </div>
    </div>
    <div class="flex justify-start mb-10 w-11/12 mx-auto p-5">
        <div class="flex flex-col gap-3 max-w-[700px]">
            <div class="font-black text-3xl">
                Dernier projet impressionnant
            </div>
            <div class="text-2xl font-bald">
                La Ville Alien de Mike Doyle
            </div>
            <div class="text-xl leading-[25px]">
                Construite à partir de 200 000 pièces, ce travail d’orfève a demandé
                plus de 600 heures à son créateur pour être finie !
                De nombreux détails impressionnants sont dissimulés ça et là, donnant
                vie à l’impressionnante structure.
                <br>
                Mike Doyle est un artiste new-yorkain jusqu’alors connu pour ses oeuvres d’art de rue, et cette nouvelle performance révèle sa polyvalence aussi bien que sa patience.
                <br>
                Chez Lego, nous sommes très fiers d’assister un tel travail, et de solliciter une si grande créativité au sein de la communauté artistique.
            </div>
            <div class="text-black-500">
                - rédigé par RACAPÉ Matys, le 01/01/2026
            </div>
        </div>
        <div class="flex justify-end h-full">
            <img src="<?= base_url('assets/villealien.webp') ?>" class="max-h-[500px] object-contain">
        </div>
    </div>
    <div class="flex justify-start mb-10 w-11/12 mx-auto p-5">
        <a href="<?= base_url("store") ?>"> <img src="<?= base_url('assets/proderive.webp') ?>"> </a>
    </div>
    <div class ="flex justify-center mx-auto p-5 font-black text-5xl mb-5">
        Vous en voulez plus ?
    </div>
    <div class="flex flex-col items-center gap-5 mb-10">
        <div class="w-11/12 p-5 bg-red-500 rounded-[10px] shadow-[0px_10px_10px_0px_rgba(0,0,0,0.50)] flex justify-center items-center">
            <a href="<?= base_url("store") ?>"
            class="text-white text-xl font-black font-['Inter'] leading-[48px]">
                Accéder au catalogue complet
            </a>
        </div>

        <div class="w-11/12 p-5 bg-gray-600 rounded-[10px] shadow-[0px_10px_10px_0px_rgba(0,0,0,0.50)] flex justify-center items-center">
            <a href="<?= base_url("account") ?>"
            class="text-white text-xl font-black font-['Inter'] leading-[48px]">
                Accéder à votre profil
            </a>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Select all carousel containers
    const carousels = document.querySelectorAll('.carousel-container');

    carousels.forEach(container => {
        const carousel = container.querySelector('.carousel');
        const btnLeft = container.querySelector('.btn-left');
        const btnRight = container.querySelector('.btn-right');

        if (!carousel || !btnLeft || !btnRight) return;

        const scrollAmount = 220; // Adjust based on your item width + gap

        btnLeft.addEventListener('click', () => {
            carousel.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
        });

        btnRight.addEventListener('click', () => {
            carousel.scrollBy({ left: scrollAmount, behavior: 'smooth' });
        });
    });
});
</script>
