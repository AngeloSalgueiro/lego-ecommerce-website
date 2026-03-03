<div class="container d-flex align-items-center my-3 min-vh-100">
    <div class="card w-100">
        <h5 class="card-header d-flex justify-content-between align-items-center">
            Manage Products
            <div class="flex gap-1">
                <?= anchor('admin', 'Back Dashboard', ['class' => 'btn btn-danger transition-all duration-300 transform hover:scale-105 hover:shadow-lg hover:brightness-110']) ?>
                <?= anchor('admin/products/create', 'Create Product', ['class' => 'btn btn-primary transition-all duration-300 transform hover:scale-105 hover:shadow-lg hover:brightness-110']) ?>
            </div>
        </h5>
        <div class="card-body">
            <table class="table">
                <thead>
                <tr>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Category</th>
                    <th>Created By</th>
                    <th>Controls</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($products as $product) : ?>
                    <tr>
                        <td>
                            <?= esc($product->name) ?>
                            <?php if (!esc($product->deleted_at)) : ?>
                                <span class="badge text-bg-success">Active</span>
                            <?php else : ?>
                                <span class="badge text-bg-danger">Deleted</span>
                            <?php endif; ?>
                        </td>
                        <td>$<?= esc($product->price) ?></td>
                        <td><?= esc($product->stock) ?></td>
                        <td><?= esc($product->category_name) ?></td>
                        <td><?= esc($product->created_by) ?></td>
                        <td class="d-flex gap-1">
                            <?= anchor('admin/products/edit/' . esc($product->id), 'Edit', ['class' => 'btn btn-primary' . ' ' . (esc($product->deleted_at) ? 'disabled' : '')]) ?>
                            <?php if (!$product->deleted_at) : ?>
                                <?= form_open('admin/products/delete/' . esc($product->id), ['method' => 'post']) ?>
                                <?= csrf_field() ?>
                                <?= form_button(['class' => 'btn btn-danger', 'type' => 'submit'], '<i class="bi bi-trash"></i>') ?>
                                <?= form_close() ?>
                            <?php else : ?>
                                <?= form_open('admin/products/restore/' . esc($product->id), ['method' => 'post']) ?>
                                <?= csrf_field() ?>
                                <?= form_button(['class' => 'btn btn-success', 'type' => 'submit'], '<i class="bi bi-arrow-clockwise"></i>') ?>
                                <?= form_close() ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php
            $html = $pager->links();
            $html = str_replace('<li', '<li class="page-item"', $html);
            $html = str_replace('<a', '<a class="page-link"', $html);
            echo $html;
            ?>
        </div>
    </div>
</div>