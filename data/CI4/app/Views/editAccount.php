<div class="flex justify-center flex-col">
    <div class="flex h-25 items-center gap-5 font-(Inter) text-[#C4C4C4] ml-10">
        <p class="hidden lg:flex hover:text-black"><a href="<?= base_url('/') ?>">Home</a></p>
        <p class="hidden lg:flex ">></p>
        <p class="hidden lg:flex hover:text-black"><a href="<?= base_url('/account') ?>">Account</a></p>
        <p class="hidden lg:flex ">></p>
        <p class="flex text-black font-medium"><a href="<?= base_url('/account/edit') ?>">Editing</a></p>
    </div>
    <div class="flex w-full justify-center">
        <div class="flex flex-col gap-6 pb-16 w-11/12 sm:w-10/12 md:w-9/12 lg:w-8/12 xl:w-7/12 2xl:w-6/12">
            <form action="/account/update" method="post">
                <?= csrf_field() ?>
                <div class="flex gap-6 *:flex-1">
                    <div class="form-item">
                        <label for="first-name">Prénom</label>
                        <input id="first-name" name="first-name" placeholder="John" type="text"
                            value="<?= esc($user->firstName) ?>" minlength="3" maxlength="50" required>
                    </div>
                    <div class="form-item">
                        <label for="last-name">Nom</label>
                        <input id="last-name" name="last-name" placeholder="Doe" type="text"
                            value="<?= esc($user->lastName) ?>" minlength="3" maxlength="50" required>
                    </div>
                </div>
                <div class="form-item">
                    <label for="email">Email</label>
                    <input id="email" name="email" placeholder="johndoe@gmail.com" type="email"
                        value="<?= esc($user->email) ?>" required>
                </div>

                <a href="<?= base_url("/account/editPassword") ?>" class="btn flex justify-center text-white transition-all duration-300 transform hover:scale-105 hover:shadow-lg hover:brightness-110"
                    type="submit">Changer de mot de passe</a>

                <div class="form-item">
                    <label for="phone-number">Numéro de Téléphone</label>
                    <input id="phone-number" name="phone-number" placeholder="+33 06 01 02 03 04" type="text"
                        value="<?= esc($user->phone_number) ?>" max_length="20">
                </div>
                <div class="flex gap-6 *:flex-1">
                    <div class="form-item">
                        <label for="country">Pays</label>
                        <input id="country" name="country" placeholder="USA" type="text"
                            value="<?= esc($user->country) ?>" max_length="100">
                    </div>
                    <div class="form-item">
                        <label for="city">Ville</label>
                        <input id="city" name="city" placeholder="Washington DC" type="text"
                            value="<?= esc($user->city) ?>" max_length="100">
                    </div>
                </div>
                <div class="form-item">
                    <label for="address">Adresse</label>
                    <input id="address" name="address" placeholder="1600 Pennsylvania, The White House" type="text"
                        value="<?= esc($user->address) ?>" max_length="255">
                </div>
                <div class="form-item">
                    <label for="zipcode">Code Postale</label>
                    <input id="zipcode" name="zipcode" placeholder="20500" type="text"
                        value="<?= esc($user->zipCode) ?>" max_length="10">
                </div>
                <div class="form-item">
                    <label for="card-number">Numéro de Carte</label>
                    <input id="card-number" name="card-number" placeholder="0000 0000 0000 0000" type="text"
                                    value="<?= esc($user->cardNumber) ?>" maxlength="16" pattern="[0-9 ]+">
                </div>
                <div class="flex gap-6 *:flex-1">
                    <div class="form-item">
                        <label for="expiry-month">Mois d'Expiration</label>
                        <input id="expiry-month" name="expiry-month" placeholder="12" type="number"
                            value="<?= esc($user->cardExpiryMonth) ?>" exact_length="2" min="1" max="12">
                    </div>
                    <div class="form-item">
                        <label for="expiry-year">Année d'Expiration</label>
                        <input id="expiry-year" name="expiry-year" placeholder="2026" type="number"
                            value="<?= esc($user->cardExpiryYear) ?>" exact_length="4" min="2026">
                    </div>
                </div>
                <button class="btn transition-all duration-300 transform hover:scale-105 hover:shadow-lg hover:brightness-110" type="submit">Submit</button>
            </form>
        </div>
    </div>
</div>