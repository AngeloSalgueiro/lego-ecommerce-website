<div class="flex flex-col w-10/12 m-auto min-h-140">
    <div class="flex h-25 items-center gap-5 font-(Inter) text-[#C4C4C4] ml-10">
        <p class="hidden lg:flex hover:text-black"><a href="<?= base_url('/') ?>">Home</a></p>
        <p class="hidden lg:flex ">></p>
        <p class="hidden lg:flex hover:text-black"><a href="<?= base_url('/account') ?>">Account</a></p>
        <p class="hidden lg:flex ">></p>
        <p class="flex text-black font-medium"><a href="<?= base_url('/orders') ?>">Orders</a></p>
    </div>
    <?php if (isset($orders) && !empty($orders)): ?>
        <div class="flex flex-col gap-10 pb-5">
            <h1 class="flex text-3xl">Vos commandes :</h1>
            <div class="flex flex-wrap gap-4 justify-center">
                <?php foreach ($orders as $order): ?>
                    <a href="<?= base_url("/orders/$order->id") ?>">
                        <div class="flex flex-col bg-[#F6F6F6] p-4 w-70 gap-2 rounded-md transition-all duration-300 transform hover:scale-105 hover:shadow-lg hover:-translate-y-2">
                            <div class="flex flex-col justify-center h-10  border-b-1 border-black">
                                <h1 class="flex justify-center text-xl">
                                    Commande <?= $order->id ?>
                                </h1>
                            </div>

                            <div class="flex flex-col p-2 pt-2 gap-3 justify-center">
                                <div class="flex justify-start">
                                    Nombre de produits :
                                    <?= $order->suborder_count ?>
                                </div>

                                <div class="flex justify-start">
                                    Créé le
                                    <?= date('d/m/Y', strtotime($order->created_at)) ?>
                                </div>

                                <div class="flex justify-start">
                                    Arrivé estimé le
                                    <?= date('d/m/Y', strtotime($order->created_at . ' +7 days')) ?>
                                </div>
                            </div>

                        </div>
                    </a>
                <?php endforeach ?>
            </div>
        </div>
        <div class="mb-20 flex justify-center mt-8">
            <?php if (isset($pager)): ?>
                <?= $pager->links('default', 'custom_pager') ?>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="flex flex-col min-h-140 justify-center items-center">
            <h1 class="flex text-3xl justify-center">Aucune commandes.</h1>
        </div>
    <?php endif ?>
</div>