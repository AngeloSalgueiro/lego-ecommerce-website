<div class="flex flex-col lg:flex-row w-48/50 m-auto mt-12">
    <div class="flex flex-col w-[100%] lg:w-[70%]">
        <div class="flex h-13 items-start gap-3 font-(Inter) text-[#888888]">
            <div class="hidden lg:flex hover:text-black transition-colors">
                <a href="<?= base_url('/') ?>" class="flex items-center gap-1">
                    Home
                </a>
            </div>
            <div class="hidden lg:flex">></div>
           <a href="<?= base_url('/infoLivraison') ?>" class="flex text-black font-medium">Livraisons à domicile</a>
        </div>
    </div>
</div>

<div class="flex w-full justify-center flex-col">
    <div class="flex justify-center font-black text-4xl text-black mb-6 relative pb-2">
        Information sur l'expédition et la livraison
    </div>
    <div class="flex justify-center bg-white py-8">
        <div class="flex flex-col justify-center gap-6 py-5 w-11/12 sm:w-10/12 md:w-9/12 lg:w-8/12 xl:w-7/12 2xl:w-6/12">
            <div class="flex flex-row gap-5 items-center">
                <div class="grid grid-cols-2 grid-rows-2 gap-4 w-[100%]">
                    <div class="flex flex-col justify-between bg-white rounded-[10px] border-2 border-solid border-(--primary) p-4 shadow-sm">
                        <div class="flex justify-center mb-2">
                            <img src="<?= base_url('assets/iconcamion.webp') ?>" class="h-10 w-10">
                        </div>
                        <div class="flex font-bold justify-center text-lg">Mode de Livraison</div>
                        <div class="flex justify-center text-gray-600">Livraison à domicile</div>
                    </div>
                    <div class="flex flex-col justify-between bg-white rounded-[10px] border-2 border-solid border-(--primary) p-4 shadow-sm">
                        <div class="flex justify-center mb-2">
                            <img src="<?= base_url('assets/iconcarte.webp') ?>" class="h-10 w-10">
                        </div>
                        <div class="flex font-bold justify-center text-lg">Zones Desservies</div>
                        <div class="flex justify-center text-gray-600">France métropolitaine</div>
                    </div>
                    <div class="flex flex-col justify-between bg-white rounded-[10px] border-2 border-solid border-(--primary) p-4 shadow-sm">
                        <div class="flex justify-center mb-2">
                            <img src="<?= base_url('assets/iconhorloge.webp') ?>" class="h-10 w-10">
                        </div>
                        <div class="flex font-bold justify-center text-lg">Délais Estimés</div>
                        <div class="flex justify-center text-gray-600">3 à 5 jours ouvrés</div>
                    </div>
                    <div class="flex flex-col justify-between bg-white rounded-[10px] border-2 border-solid border-(--primary) p-4 shadow-sm">
                        <div class="flex justify-center mb-2">
                            <img src="<?= base_url('assets/iconbillet.webp') ?>" class="h-10 w-10">
                        </div>
                        <div class="flex font-bold justify-center text-lg">Frais de Livraison</div>
                        <div class="flex justify-center text-gray-600">Gratuite</div>
                    </div>
                </div>
            </div>
            <div>
                <div class="flex justify-center font-black text-2xl text-black mb-2 relative pb-2">
                    Transporteur
                </div>
                <div class="flex justify-center">
                    <img src="<?= base_url('assets/colissimo.webp') ?>" class="w-[70%]">
                </div>
            </div>
            <div class="faq max-w-3xl mx-auto my-5 px-5">
                <h1 class="text-3xl font-bold text-gray-900 mb-8">
                    Questions concernant nos services de livraison
                </h1>

                
                <details class="border-b border-gray-200 py-4">
                    <summary class="text-lg font-semibold cursor-pointer flex justify-between items-center">
                    Puis-je modifier mon adresse après la commande ?
                    <span class="text-xl transition-transform duration-300">⌄</span>
                    </summary>
                    <p class="mt-3 text-gray-600 leading-relaxed">
                    Non, l'adresse ne peut plus être modifiée après validation.
                    </p>
                </details>

                <details class="border-b border-gray-200 py-4">
                    <summary class="text-lg font-semibold cursor-pointer flex justify-between items-center">
                    Combien de temps faudra-t-il pour expédier ma commande ?
                    <span class="text-xl transition-transform duration-300">⌄</span>
                    </summary>
                    <p class="mt-3 text-gray-600 leading-relaxed">
                    Les commandes sont expédiées sous 3 à 5 jours ouvrées.
                    </p>
                </details>

                <details class="border-b border-gray-200 py-4">
                    <summary class="text-lg font-semibold cursor-pointer flex justify-between items-center">
                    Que faire en cas de retard ?
                    <span class="text-xl transition-transform duration-300">⌄</span>
                    </summary>
                    <p class="mt-3 text-gray-600 leading-relaxed">
                    Contacter notre service client via la page <a href="<?= base_url('/contact') ?>" class="text-(--primary)">Contact</a>.
                    </p>
                </details>
                </section>
            </div>
        </div>
    </div>
</div>
