<?php require_once APP_PATH . 'views/layouts/header.php'; ?>

<div class="container my-5">
    <h1><i class="bi bi-grid"></i> Nos Produits</h1>
    <hr>

    <div class="row">
        <div class="col-md-3">
            <div class="card">
                <div class="card-header">
                    <h5><i class="bi bi-funnel"></i> Filtres</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="<?= BASE_URL ?>product/index">
                        <div class="mb-3">
                            <label class="form-label">Recherche</label>
                            <input type="text" name="search" class="form-control" value="<?= $_GET['search'] ?? '' ?>" placeholder="Nom du produit...">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Catégorie</label>
                            <select name="category" class="form-select">
                                <option value="">Toutes</option>
                                <?php foreach ($categories as $category): ?>
                                <option value="<?= $category['id'] ?>" <?= (isset($_GET['category']) && $_GET['category'] == $category['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($category['name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Prix min</label>
                            <input type="number" name="min_price" class="form-control" value="<?= $_GET['min_price'] ?? '' ?>" step="0.01">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Prix max</label>
                            <input type="number" name="max_price" class="form-control" value="<?= $_GET['max_price'] ?? '' ?>" step="0.01">
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Rechercher
                        </button>
                        <a href="<?= BASE_URL ?>product/index" class="btn btn-outline-secondary w-100 mt-2">
                            Réinitialiser
                        </a>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <?php if (empty($products)): ?>
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> Aucun produit trouvé
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($products as $product): ?>
                    <div class="col-md-4 col-sm-6">
                        <div class="card h-100">
                            <?php if ($product['image']): ?>
                            <img src="<?= BASE_URL ?>uploads/<?= $product['image'] ?>" class="card-img-top product-image" alt="<?= htmlspecialchars($product['name']) ?>">
                            <?php else: ?>
                            <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="bi bi-image" style="font-size: 3rem;"></i>
                            </div>
                            <?php endif; ?>
                            <div class="card-body">
                                <span class="badge bg-info mb-2"><?= htmlspecialchars($product['category_name']) ?></span>
                                <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                                <p class="card-text text-truncate"><?= htmlspecialchars($product['description']) ?></p>
                                <p class="h4 text-primary"><?= formatPrice($product['price']) ?></p>
                            </div>
                            <div class="card-footer bg-white">
                                <div class="d-flex gap-2">
                                    <a href="<?= BASE_URL ?>product/view/<?= $product['slug'] ?>" class="btn btn-outline-primary flex-fill">
                                        <i class="bi bi-eye"></i> Voir
                                    </a>
                                    <form action="<?= BASE_URL ?>cart/add" method="POST" class="flex-fill">
                                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-primary w-100">
                                            <i class="bi bi-cart-plus"></i> Ajouter
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <?php if ($total_pages > 1): ?>
                <nav class="mt-4">
                    <ul class="pagination justify-content-center">
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?= $i == $current_page ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?><?= !empty($_GET['category']) ? '&category=' . $_GET['category'] : '' ?><?= !empty($_GET['search']) ? '&search=' . $_GET['search'] : '' ?>">
                                <?= $i ?>
                            </a>
                        </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>
