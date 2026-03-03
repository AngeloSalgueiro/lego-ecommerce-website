<form action="" method="get">
    <div class="mb-6">
        <h4 class="font-semibold font-['Poppins'] mb-2">Recherche</h4>
        <div class="space-y-2">
            <div class="flex items-center gap-2">
                <input type="text" name="searchContent" placeholder="Rechercher..."
                    value="<?= esc($request->getGet('searchContent') ?? '') ?>" class="h-10 w-40 rounded text-grey">
            </div>
        </div>
    </div>


    <div class="mb-6">
        <h4 class="font-semibold font-['Poppins'] mb-2">Catégories</h4>
        <div class="space-y-2">
            <div class="flex items-center gap-2">
                <div class="flex items-center gap-2">
                    <select name="category" class="h-10 w-40 rounded text-grey border border-gray-300 pl-2" onchange="this.form.submit();">
                        <option value="">All Categories</option>
                        <?php if (isset($categories)): ?>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= esc($cat['name']) ?>" <?= (esc($request->getGet('category') ?? '') === $cat['name']) ? 'selected' : '' ?>>
                                    <?= esc($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
            </div>
        </div>
    </div>


    <div class="mb-6">
        <h4 class="font-semibold font-['Poppins'] mb-2">Prix: $<span id="minPriceLabel">0</span> - $<span
                id="maxPriceLabel">1000</span></h4>
        <div class="space-y-2">
            <div class="flex flex-col gap-2">
                <input type="range" id="minPrice" name="min_price" min="0" max="1000"
                    value="<?= esc($request->getGet('min_price') ?? 0) ?>">
                <input type="range" id="maxPrice" name="max_price" min="0" max="1000"
                    value="<?= esc($request->getGet('max_price') ?? 1000) ?>">

                <div class="flex gap-2">
                    <input type="number" id="minPriceInput" value="<?= esc($request->getGet('min_price') ?? 0) ?>"
                        min="0" max="1000" class="h-10 w-20 rounded text-grey">
                    <input type="number" id="maxPriceInput" value="<?= esc($request->getGet('max_price') ?? 1000) ?>"
                        min="0" max="1000" class="h-10 w-20 rounded text-grey">
                </div>
            </div>
        </div>
    </div>

    <div class="mb-6">
        <h4 class="font-semibold font-['Poppins'] mb-2">Trier par:</h4>
        <select name="sort" class="h-10 w-48 rounded border border-gray-300 px-2" onchange="this.form.submit();">

            <option value="">Aucun tri</option>

            <option value="name_asc" <?= ($request->getGet('sort') === 'name_asc') ? 'selected' : '' ?>>
                Nom A–Z
            </option>

            <option value="name_desc" <?= ($request->getGet('sort') === 'name_desc') ? 'selected' : '' ?>>
                Nom Z–A
            </option>

            <option value="price_asc" <?= ($request->getGet('sort') === 'price_asc') ? 'selected' : '' ?>>
                Prix croissant
            </option>

            <option value="price_desc" <?= ($request->getGet('sort') === 'price_desc') ? 'selected' : '' ?>>
                Prix décroissant
            </option>

            <option value="rating_desc" <?= ($request->getGet('sort') === 'rating_desc') ? 'selected' : '' ?>>
                Meilleure note
            </option>

            <option value="rating_asc" <?= ($request->getGet('sort') === 'rating_asc') ? 'selected' : '' ?>>
                Moins bonne note
            </option>

        </select>
    </div>

    <input type="submit" value="Appliquer les filtres"
        class="w-full bg-blue-600 cursor-pointer text-white py-2 rounded-lg font-semibold font-['Poppins'] hover:bg-blue-700 transition-colors">
</form>