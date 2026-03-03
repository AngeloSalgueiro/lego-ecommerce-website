<header class="flex justify-center h-18 bg-(--primary)">
    <div class="flex flex-between items-center lg:w-[80%] justify-between">

        <a href="<?= base_url("/") ?>"><img src="<?= base_url('assets/lego.webp') ?>" alt="lego"
                class="w-24 min-w-24"></a>

        <form action="<?= base_url("store") ?>" class="bg-white flex-row rounded-xl lg:w-[30%] hidden lg:flex"
            method="get">
            <?= csrf_field() ?>
            <input type="text" name="searchContent" placeholder="Search"
                class="focus:outline-none bg-white hidden lg:flex">
        </form>


        <nav aria-label="Main navigation" class="w-[30%] min-w-100 hidden lg:flex">
            <ul class="flex w-full justify-between gap-8 font-(Cera Pro) font-medium text-xl underline-offset-2">
                <li class="hover:opacity-100 opacity-40 cursor-pointer">
                    <a href="<?= base_url('/') ?>">Home</a>
                </li>
                <li class="hover:opacity-100 opacity-40 cursor-pointer">
                    <a href="<?= base_url("store") ?>">Store</a>
                </li>
                <li class="hover:opacity-100 opacity-40 cursor-pointer">
                    <a href="<?= base_url("about") ?>">About</a>
                </li>
                <li class="hover:opacity-100 opacity-40 cursor-pointer">
                    <a href="<?= base_url("contact") ?>">Contact Us</a>
                </li>
            </ul>
        </nav>

        <div class="flex gap-5">
            <img src="<?= base_url('assets/search.svg') ?>" alt="" id="" class="flex lg:hidden w-7 cursor-pointer">

            <a href="<?= base_url("account") ?>" class="group">
                <img src="<?= base_url('assets/empty-user.svg') ?>" class="w-7 min-w-7 group-hover:hidden">
                <img src="<?= base_url('assets/filled-user.svg') ?>" class="w-7 hidden min-w-7 group-hover:flex">
            </a>
            <a href="<?= base_url("favorite") ?>" class="group">
                <img src="<?= base_url('assets/heart-regular-full.svg') ?>" alt=""
                    class="w-7 min-w-7 group-hover:hidden">
                <img src="<?= base_url('assets/heart-solid-full.svg') ?>" alt=""
                    class=" w-7 min-w-7 hidden group-hover:flex">
            </a>
            <a href="<?= base_url("cart") ?>" class="group">
                <img src="<?= base_url('assets/empty-cart.svg') ?>" alt="" class="w-7 min-w-7 group-hover:hidden">
                <img src="<?= base_url('assets/filled-cart.svg') ?>" class="w-7 min-w-7 hidden group-hover:flex">
            </a>
            <img src="<?= base_url('assets/bars.svg') ?>" alt="" id="hamburger"
                class="flex lg:hidden w-7 cursor-pointer">
        </div>
    </div>
</header>
<section id="menu" class="hidden absolute top-16 right-0 w-8/12 bg-white z-50 p-6 rounded-lg shadow-lg md:hidden">
    <div class="flex flex-col text-xl items-end">
        <ul class="flex flex-col gap-5 py-4 w-full font-medium">
            <li class="hover:opacity-100 opacity-40 cursor-pointer"><a href="<?= base_url('/') ?>">Home</a></li>
            <li class="hover:opacity-100 opacity-40 cursor-pointer"><a href="<?= base_url("store") ?>">Store</a></li>
            <li class="hover:opacity-100 opacity-50 cursor-pointer"><a href="<?= base_url("about") ?>">About</a></li>
            <li class="hover:opacity-100 opacity-50 cursor-pointer"><a href="<?= base_url("contact") ?>">Contact Us</a></li>
        </ul>
    </div>
</section>