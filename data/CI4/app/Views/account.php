<section class="flex justify-center flex-col">
    <div class="flex h-25 items-center gap-5 font-(Inter) text-[#C4C4C4] ml-10">
        <p class="hidden lg:flex hover:text-black"><a href="<?= base_url('/') ?>">Home</a></p>
        <p class="hidden lg:flex ">></p>
        <p class="flex text-black font-medium"><a href="<?= base_url('/account') ?>">Account</a></p>
    </div>
    <div class="flex w-full justify-center">
        <div class="flex flex-col gap-6 pb-16 w-11/12 sm:w-10/12 md:w-9/12 lg:w-8/12 xl:w-7/12 2xl:w-6/12">
            <div class="bg-gray-200 flex flex-col rounded-[10px]">
                <div class="bg-red-500 rounded-t-[10px]">
                    <br>
                </div>
                <div class="flex inline-flex py-5 pr-2">
                    <img src="<?= base_url('assets/profile-circle.webp') ?>">
                    <div class="bg-white flex flex-col w-full rounded-[10px] px-2">
                        <div class="text-gray-500 italic">
                            Nom d'utilsateur :
                        </div>
                        <div class="text-black font-black">
                            <?= esc($user->firstName) ?>
                            <?= esc($user->lastName) ?>
                        </div>
                        <div class="text-gray-500 italic">
                            Adresse Email :
                        </div>
                        <div class="text-black font-black">
                            <?= esc($user->email ?: 'Non renseigné') ?>
                        </div>
                        <div class="text-gray-500 italic">
                            Numéro de Téléphone :
                        </div>
                        <div class="text-black font-black">
                            <?= esc($user->phone_number ?: 'Non renseigné') ?>
                        </div>
                        <table class="flex flex-col">
                            <thead>
                                <tr class="flex flex-row">
                                    <th class="flex w-[30%] text-gray-500 italic">
                                        Pays :
                                    </th>
                                    <th class="flex w-[70%] text-gray-500 italic"">
                                        Ville :
                                    </th>
                                </tr>                            
                            </thead>
                            <tbody>
                                <tr class=" flex flex-row">
                                    <th class="flex w-[30%] text-black font-black">
                                        <?= esc($user->country ?: 'Non renseigné') ?>
                                    </th>
                                    <th class="flex w-[70%] text-black font-black">
                                        <?= esc($user->city ?: 'Non renseigné') ?>
                                    </th>
                                </tr>
                            </tbody>
                        </table>
                        <table class="flex flex-col">
                            <thead>
                                <tr class="flex flex-row">
                                    <th class="flex w-[30%] text-gray-500 italic">
                                        Code Postale :
                                    </th>
                                    <th class="flex w-[70%] text-gray-500 italic"">
                                    Adresse Postale :
                                </th>
                            </tr>                            
                        </thead>
                        <tbody>
                            <tr class=" flex flex-row">
                                    <th class="flex w-[30%] text-black font-black">
                                        <?= esc($user->zipCode ?: 'Non renseigné') ?>
                                    </th>
                                    <th class="flex w-[70%] text-black font-black">
                                        <?= esc($user->address ?: 'Non renseigné') ?>
                                    </th>
                                </tr>
                                </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <a href="<?= base_url("/account/edit") ?>" class="flex bg-gray-500 text-white round-md font-medium justify-center items-center h-10 w-full
                rounded-md transition-all duration-300 transform hover:scale-105 hover:shadow-lg hover:brightness-110">Modifier
                les informations du compte</a>
                <a href="<?= base_url("/orders") ?>" class="flex bg-gray-500 text-white round-md font-medium justify-center items-center h-10 w-full
                rounded-md transition-all duration-300 transform hover:scale-105 hover:shadow-lg hover:brightness-110">Accèder aux commandes</a>
            <div class="flex justify-evenly gap-5">
                <a href="<?= base_url("/account/logout") ?>" class="flex bg-(--primary) text-white round-md font-medium justify-center items-center h-10 w-full
                    rounded-md transition-all duration-300 transform hover:scale-105 hover:shadow-lg hover:brightness-110">Se
                    déconnecté</a>
                <a href="<?= base_url("/account/delete/" . urlencode($user->id)) ?>" class="flex bg-white text-(--primary) round-md font-medium justify-center items-center h-10 w-full
                    rounded-md border-2 border-solid transition-all duration-300 transform hover:scale-105 hover:shadow-lg hover:brightness-110">Supprimer
                    le compte</a>
            </div>
        </div>
    </div>
</section>