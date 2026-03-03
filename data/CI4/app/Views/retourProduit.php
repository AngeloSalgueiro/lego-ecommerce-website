<div class="flex flex-col lg:flex-row w-48/50 m-auto mt-12">
    <div class="flex flex-col w-[100%] lg:w-[70%]">
        <div class="flex h-13 items-start gap-3 font-(Inter) text-[#888888]">
            <div class="hidden lg:flex hover:text-black transition-colors">
                <a href="<?= base_url('/') ?>" class="flex items-center gap-1">
                    Home
                </a>
            </div>
            <div class="hidden lg:flex">></div>
           <a href="<?= base_url('/retourProduit') ?>" class="flex text-black font-medium">Retour de produit</a>
        </div>
    </div>
</div>
<div class="flex justify-center bg-white py-8">
    <div class="flex flex-col justify-center py-5 w-11/12 sm:w-10/12 md:w-9/12 lg:w-8/12 xl:w-7/12 2xl:w-6/12">
        <div class="flex justify-center font-black text-4xl text-black mb-6 relative pb-2">
            Retours et rappels de produits Lego
        </div>
        <div class=" bg-gray-200 flex flex-row rounded-t-[10px]">
            <div class="ml-10">
                <div class="flex justify-start font-extrabold text-xl my-3">
                    RETOUR
                </div>
            </div>
        </div>
        <details class="border-solid border-2 border-gray-200">
                <summary class="flex justify-between cursor-pointer mx-10 font-semibold text-lg my-3">
                Droit de rétractation
                <span class="text-xl transition-transform duration-300">⌄</span>
                </summary>
                <p class="mt-3 text-gray-600 leading-relaxed mx-10">
                    Conformément à la loi, vous disposez de 14 jours pour retourner un produit.
                </p>
        </details>

        <details class="border-solid border-2 border-gray-200">
                <summary class="flex justify-between cursor-pointer mx-10 font-semibold text-lg my-3">
                Condition de retour
                <span class="text-xl transition-transform duration-300">⌄</span>
                </summary>
                <p class="mt-3 text-gray-600 leading-relaxed mx-10">
                    Un produit ne peut-être retourné que s'il n'est pas utilisé, dans son emballage d'origine et il est munie d'une preuve d'achat.
                </p>
        </details>

        <details class="border-solid border-2 border-gray-200">
                <summary class="flex justify-between cursor-pointer mx-10 font-semibold text-lg my-3">
                Procédure
                <span class="text-xl transition-transform duration-300">⌄</span>
                </summary>
                <p class="mt-3 text-gray-600 leading-relaxed mx-10">
                    1.Se connecter à son compte<br>
                    2.Accéder à la commande<br>
                    3.Faire une demande de retour<br>
                    4.Envoyer le colis
                </p>
        </details>

        <details class="border-solid border-2 border-gray-200 rounded-b-[10px]">
                <summary class="flex justify-between cursor-pointer mx-10 font-semibold text-lg my-3">
                Remboursement
                <span class="text-xl transition-transform duration-300">⌄</span>
                </summary>
                <p class="mt-3 text-gray-600 leading-relaxed mx-10">
                    Un remboursement sera effectué une fois la réception du colis et la validité du retour sous 7 à 14 jours à l'endroit où l'argent à été prélevé.
                </p>
        </details>
        <div class=" bg-gray-200 flex flex-row mt-10 rounded-t-[10px]">
            <div class="ml-10">
                <div class="flex justify-start font-extrabold text-xl my-3">
                    RAPPEL
                </div>
            </div>
        </div>
        <details class="border-solid border-2 border-gray-200">
                <summary class="flex justify-between cursor-pointer mx-10 font-semibold text-lg my-3">
                Rappel de produit
                <span class="text-xl transition-transform duration-300">⌄</span>
                </summary>
                <p class="mt-3 text-gray-600 leading-relaxed mx-10">
                    Un rappel est déclenché lorsqu’un produit présente un risque pour la sécurité.
                </p>
        </details>

        <details class="border-solid border-2 border-gray-200">
                <summary class="flex justify-between cursor-pointer mx-10 font-semibold text-lg my-3">
                Comment êtes vous informé ?
                <span class="text-xl transition-transform duration-300">⌄</span>
                </summary>
                <p class="mt-3 text-gray-600 leading-relaxed mx-10">
                    En cas de rappel d'un produit vous serez informé par email ou le rappel sera notifié sur notre site internet.
        </details>

        <details class="border-solid border-2 border-gray-200">
                <summary class="flex justify-between cursor-pointer mx-10 font-semibold text-lg my-3">
                Procédure
                <span class="text-xl transition-transform duration-300">⌄</span>
                </summary>
                <p class="mt-3 text-gray-600 leading-relaxed mx-10">
                    1.Cessez immédiatement l'utilisation<br>
                    2.Suivre les instructions communiquées<br>
                </p>
        </details>

        <details class="border-solid border-2 border-gray-200 rounded-b-[10px]">
                <summary class="flex justify-between cursor-pointer mx-10 font-semibold text-lg my-3">
                Remboursement
                <span class="text-xl transition-transform duration-300">⌄</span>
                </summary>
                <p class="mt-3 text-gray-600 leading-relaxed mx-10">
                    Un remboursement sera effectué une fois la réception du colis et la validité du retour sous 7 à 14 jours à l'endroit où l'argent à été prélevé ou un échange sera garanti.
                </p>
        </details>
        <div class="flex flex-col">
            <div class="flex justify-center font-black text-2xl text-black my-6 relative pb-2">
                Une question ? Contactez notre service client !
            </div>
            <div class="flex justify-center">
                <a href="<?= base_url("/contact") ?>" class="flex justify-center items-center bg-(--primary) rounded-[10px] h-10 w-full text-white font-bold">Contacter le support </a>
            </div>
        </div>
    </div>
</div>