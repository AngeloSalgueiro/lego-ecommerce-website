<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card w-300">
        <h5 class="card-header d-flex justify-content-between align-items-center ">
            Admin Dashboard
            <?= form_open('admin/logout') ?>
            <?= csrf_field() ?>
            <?= form_submit('', 'Logout', ['class' => 'btn btn-danger transition-all duration-300 transform hover:scale-105 hover:shadow-lg hover:brightness-110']) ?>
            <?= form_close() ?>
        </h5>
        <div class="card-body">
            <?= anchor('admin/products', 'Manage Products', ['class' => 'btn btn-primary transition-all duration-300 transform hover:scale-105 hover:shadow-lg hover:brightness-110']) ?>
        </div>
    </div>
</div>