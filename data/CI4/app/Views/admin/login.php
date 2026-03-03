<div class="container d-flex align-items-center my-3 min-vh-100">
    <div class="card w-100">
        <h5 class="card-header">Login</h5>
        <div class="card-body">
            <?= form_open('admin/login', ['method' => 'post']) ?>
            <?= csrf_field() ?>
            <div class="mb-3">
                <?= form_label('Username', 'username', ['class' => 'form-label']) ?>
                <?= form_input(['class' => 'form-control', 'type' => 'text', 'value' => old('username'), 'name' => 'username', 'id' => 'username']) ?>
            </div>
            <div class="mb-3">
                <?= form_label('Password', 'password', ['class' => 'form-label']) ?>
                <?= form_input(['class' => 'form-control', 'type' => 'password', 'name' => 'password', 'id' => 'password']) ?>
            </div>
            <?= form_submit(['class' => 'btn btn-primary w-100 transition-all duration-300 transform hover:scale-105 hover:shadow-lg hover:brightness-110'], 'Login') ?>
            <?= form_close() ?>
        </div>
    </div>
</div>