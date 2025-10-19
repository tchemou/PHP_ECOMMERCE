<?php require_once APP_PATH . 'views/layouts/header.php'; ?>

<div class="container my-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>">Accueil</a></li>
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>product/index">Produits</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($category['name']) ?></li>
        </ol>
    </nav>

    <!-- En-tête de catégorie -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="display-4"><?= htmlspecialchars($category['name']) ?></h1>
            <?php if (!empty($category['description'])): ?>
                <p class="lead text-muted"><?= htmlspecialchars($category['description']) ?></p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Produits -->
    <?php if (!empty($products)): ?>
        <div class="row g-4">
            <?php foreach ($products as $product): ?>
                <div class="col-md-4 col-sm-6">
                    <div class="card h-100">
                        <?php if ($product['image']): ?>
                            <img src="<?= BASE_URL ?>uploads/<?= htmlspecialchars($product['image']) ?>" 
                                 class="card-img-top product-image" 
                                 alt="<?= htmlspecialchars($product['name']) ?>"
                                 style="height: 250px; object-fit: cover;">
                        <?php else: ?>
                            <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 250px;">
                                <i class="bi bi-image" style="font-size: 3rem;"></i>
                            </div>
                        <?php endif; ?>
                        
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                            <p class="card-text text-truncate"><?= htmlspecialchars($product['description']) ?></p>
                            <p class="h4 text-primary"><?= formatPrice($product['price']) ?></p>
                            
                            <?php if ($product['stock'] > 0): ?>
                                <span class="badge bg-success">En stock</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Rupture de stock</span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="card-footer bg-white">
                            <div class="d-flex gap-2">
                                <a href="<?= BASE_URL ?>product/view/<?= htmlspecialchars($product['slug']) ?>" 
                                   class="btn btn-outline-primary flex-fill">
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

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
            <nav aria-label="Navigation des pages" class="mt-4">
                <ul class="pagination justify-content-center">
                    <?php if ($current_page > 1): ?>
                        <li class="page-item">
                            <a class="page-link" 
                               href="<?= BASE_URL ?>product/category/<?= htmlspecialchars($category['slug']) ?>?page=<?= $current_page - 1 ?>">
                                Précédent
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?= $i == $current_page ? 'active' : '' ?>">
                            <a class="page-link" 
                               href="<?= BASE_URL ?>product/category/<?= htmlspecialchars($category['slug']) ?>?page=<?= $i ?>">
                                <?= $i ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                    
                    <?php if ($current_page < $total_pages): ?>
                        <li class="page-item">
                            <a class="page-link" 
                               href="<?= BASE_URL ?>product/category/<?= htmlspecialchars($category['slug']) ?>?page=<?= $current_page + 1 ?>">
                                Suivant
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        <?php endif; ?>

    <?php else: ?>
        <div class="alert alert-info" role="alert">
            <h4 class="alert-heading"><i class="bi bi-info-circle"></i> Aucun produit disponible</h4>
            <p>Il n'y a actuellement aucun produit dans cette catégorie.</p>
            <hr>
            <a href="<?= BASE_URL ?>product/index" class="btn btn-primary">
                <i class="bi bi-arrow-left"></i> Voir tous les produits
            </a>
        </div>
    <?php endif; ?>
</div>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>