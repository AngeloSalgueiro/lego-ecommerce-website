<img alt="background" class="h-screen absolute left-0 top-0 w-screen -z-1" src="assets/background.jpg">
<div class="flex items-center justify-center h-screen">
    <div class="card">
        <div class="card-header">
            <p class="card-title">Register an account</p>
            <p class="card-description">Enter your informations below to register an account</p>
        </div>
        <?= session()->getFlashdata("error") ?>
        <?= validation_list_errors() ?>
        <form action="register" id="form" method="post">
            <?= csrf_field() ?>
            <div class="form-item">
                <label for="first-name">First Name</label>
                <input id="first-name" name="first-name" placeholder="John" required type="text">
            </div>
            <div class="form-item">
                <label for="last-name">Last Name</label>
                <input id="last-name" name="last-name" placeholder="Doe" required type="text">
            </div>
            <div class="form-item">
                <label for="email">Email</label>
                <input id="email" name="email" placeholder="johndoe@gmail.com" required type="email">
            </div>
            <div class="form-item">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" placeholder="Enter your password" required
                    minlength="8" maxlength="255" pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*\W).+"
                    title="Password must be 8-255 characters long, contain at least one uppercase letter, one lowercase letter, one number, and one special character.">
            </div>
            <div class="form-item">
                <label for="confirm-password">Confirm Password</label>
                <input id="confirm-password" name="confirm-password" required type="password">
            </div>
        </form>
        <div class="card-footer">
            <button class="btn transition-all duration-300 transform hover:scale-105 hover:shadow-lg hover:brightness-110" form="form" type="submit">Register</button>
            <div class="flex gap-1 justify-center">
                <p class="muted">Already have an account?</p>
                <?= anchor("login", "Login", ["class" => "muted underline underline-offset-4"]) ?>
            </div>
        </div>
    </div>
</div>