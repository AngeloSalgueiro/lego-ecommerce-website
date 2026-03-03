<footer class="flex justify-center bg-[#7D2022]  flex-col">
    <div class="flex margin-20 w-[80%] h-[80%] text-[#CFCFCF] sm:flex-row flex-col gap-8 m-auto mt-30 mb-6">
        <div class="flex sm:w-[40%] sm:flex-row flex-col w-[80%] justify-between gap-2">
            <a href="<?= base_url("/") ?>"><img src="<?= base_url('assets/lego.webp') ?>" alt="lego"
                                                class="w-32 min-w-32"></a>
            <p class="flex w-[%90]">LEGO System A/S, DK-7190 Billund, Denmark.
                Tous droits réservés. L'utilisation de ce site implique
                que vous acceptez les conditions d'utilisation.</p>
        </div>
        <ul class="flex gap-5 flex-col">
            <li class="text-white font-bold">
                Services
            </li>
            <li>
                <a href="<?= base_url("") ?>">Accueil</a>
            </li>
            <li>
                <a href="<?= base_url("store") ?>">Catalogue</a>
            </li>
            <li>
                <a href="<?= base_url("login") ?>">Connexion</a>
            </li>
            <li>
                <a href="<?= base_url("register") ?>">Inscription</a>
            </li>
            <li>
                Mentions légales & Conditions d’utilisation
            </li>
            <li>
                Carrière
            </li>
        </ul>
        <ul class="flex gap-5 flex-col">
            <li class="text-white font-bold">
                Assistance to the buyer
            </li>
            <li>
                <a href="<?= base_url("contact") ?>">Contactez-nous !</a>
            </li>
            <li>
                <a href="<?= base_url("infoLivraison") ?>">Livraisons à domicile</a>
            </li>
            <li>
                Configuration des cookies
            </li>
            <li>
                Garanties
            </li>
            <li>
                <a href="<?= base_url("retourProduit") ?>">Retours et rappels de produits</a>
            </li>
            <li>
                Conditions Générales
            </li>
        </ul>
    </div>
    <div class="w-[80%] m-auto mb-30">
        <ul class="flex flex-row gap-8 ">
            <li><a href="https://x.com/LEGO_Group"><img src="<?= base_url("assets/twitter.webp") ?>" alt=""></a></li>
            <li><a href="https://www.facebook.com/LEGO/"><img src="<?= base_url("assets/facebook.webp") ?>" alt=""></a>
            </li>
            <li><a href="https://www.tiktok.com/@lego"><img src="<?= base_url("assets/tiktok.webp") ?>" alt=""></a></li>
            <li><a href="https://www.instagram.com/legofrance_official/"><img
                            src="<?= base_url("assets/instagram.webp") ?>" alt=""></a></li>
        </ul>
    </div>
</footer>