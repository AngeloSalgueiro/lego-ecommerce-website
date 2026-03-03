<div class="flex justify-center flex-col">
    <div class="flex h-25 items-center gap-5 font-(Inter) text-[#C4C4C4] ml-10">
        <p class="hidden lg:flex hover:text-black"><a href="<?= base_url('/') ?>">Home</a></p>
        <p class="hidden lg:flex ">></p>
        <p class="hidden lg:flex hover:text-black"><a href="<?= base_url('/account') ?>">Account</a></p>
        <p class="hidden lg:flex ">></p>
        <p class="hidden lg:flex hover:text-black"><a href="<?= base_url('/account/edit') ?>">Editing</a></p>
        <p class="hidden lg:flex ">></p>
        <p class="flex text-black font-medium"><a href="<?= base_url('/account/editPassword') ?>">Password editing</a>
        </p>
    </div>
    <div class="flex w-full justify-center">
        <div class="flex flex-col gap-6 pb-16 w-11/12 sm:w-10/12 md:w-9/12 lg:w-8/12 xl:w-7/12 2xl:w-6/12">
            <form action="/account/updatePassword" method="post">
                <?= csrf_field() ?>
                <div class="form-item">
                    <label for="password">Mot de passe</label>
                    <input id="password" name="password" placeholder="Enter your password" type="password" required title="Password required.">
                    
                </div>

                <div class="form-item">
                    <label for="new-password">Nouveau mot de passe</label>
                    <input type="password" name="new-password" id="new-password" required placeholder="New password"
                        minlength="8" maxlength="255" pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*\W).+"
                        title="Password must be 8-255 characters long, contain at least one uppercase letter, one lowercase letter, one number, and one special character.">
                </div>

                <div class="form-item">
                    <label for="confirm-password">Confirmer mot de passe</label>
                    <input id="confirm-password" name="confirm-password" type="password" placeholder="Confirm new password" required title="Password confirmation required.">
                </div>

                <button class="btn transition-all duration-300 transform hover:scale-105 hover:shadow-lg hover:brightness-110" type="submit">Submit</button>
            </form>
        </div>
    </div>
</div>