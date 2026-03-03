<img alt="background" class="h-screen absolute left-0 top-0 w-screen -z-1" src="assets/background.jpg">
<div class="flex items-center justify-center h-screen">
    <div class="card">
        <div class="card-header">
            <p class="card-title">Login to your account</p>
            <p class="card-description">Enter your email below to login to your account</p>
        </div>
        <?= session()->getFlashdata("error") ?>
        <?= validation_list_errors() ?>
        <form action="login" id="form" method="post">
            <?= csrf_field() ?>
            <div class="form-item">
                <label for="email">Email</label>
                <input id="email" name="email" placeholder="johndoe@gmail.com" required type="email">
            </div>
            <div class="form-item">
                <label for="password">Password</label>
                <input id="password" name="password" required type="password">
            </div>
        </form>
        <div class="card-footer">
            <button class="btn transition-all duration-300 transform hover:scale-105 hover:shadow-lg hover:brightness-110" form="form" type="submit">Login</button>
            <div class="flex gap-1 justify-center">
                <p class="muted">Don't have an account?</p>
                <?= anchor("register", "Register", ["class" => "muted underline underline-offset-4"]) ?>
            </div>
        </div>
    </div>
</div>