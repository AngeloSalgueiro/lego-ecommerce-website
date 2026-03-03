<div class="container d-flex align-items-center my-3 min-vh-100">
    <div class="card w-100">
        <h5 class="card-header d-flex justify-content-between align-items-center">
            Edit Product
            <div>
                <?= anchor('admin/products', 'Back Products', ['class' => 'btn btn-danger transition-all duration-300 transform hover:scale-105 hover:shadow-lg hover:brightness-110']) ?>
                <button class="btn btn-primary transition-all duration-300 transform hover:scale-105 hover:shadow-lg hover:brightness-110" form="form" type="submit">Edit Product</button>
            </div>
        </h5>
        <div class="card-body">
            <form action="<?= base_url('/admin/products/update/' . $product->id) ?>" method="post" enctype="multipart/form-data" id="form">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label" for="name">Name</label>
                    <input class="form-control" type="text" minlength="8" value="<?= old('name', $product->name) ?>" name="name" id="name" required>
                </div>
                <img class="img-fluid d-flex mx-auto mb-3" src="<?= base_url($images[0]->path) ?>" alt="<?= $images[0]->path ?>">
                <div class="mb-3">
                    <label class="form-label" for="image">Image</label>
                    <input class="form-control" type="file" accept="image/*" name="image" id="image">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="description">Description</label>
                    <textarea class="form-control" name="description" id="description" cols="30" rows="10"><?= old('description', $product->description) ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="price">Price</label>
                    <input class="form-control" type="number" min="0" step="0.01" value="<?= old('price', $product->price) ?>" name="price" id="price" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="stock">Stock</label>
                    <input class="form-control" type="number" min="0" value="<?= old('stock', $product->stock) ?>" name="stock" id="stock" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="category_id">Category</label>
                    <select class="form-select" name="category_id" id="category_id" required>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category['id'] ?>" <?= $category['id'] == old('category_id', $product->category_id) ? 'selected' : '' ?>><?= esc($category['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="discount_id">Discount Type</label>
                    <select class="form-select" name="discount_id" id="discount_id">
                        <option value="<?=null?>">No Discount</option>
                        <?php foreach ($discountTypes as $discountType): ?>
                            <option value="<?= $discountType['id'] ?>" <?= $discountType['id'] == old('discount_type', $product->discount_id) ? 'selected' : '' ?>><?= esc($discountType['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="discount_value">Discount Value</label>
                    <input class="form-control" type="number" min="0" step="0.01" value="<?= old('discount_value', $product->discount_value) ?>" name="discount_value" id="discount_value">
                </div>
                <input type="hidden" value="<?= $product->created_by ?>" name="created_by" id="created_by" required>
            </form>
        </div>
    </div>
</div>