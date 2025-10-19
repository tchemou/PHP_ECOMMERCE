<?php require_once APP_PATH . 'views/layouts/header.php'; ?>

<div class="container my-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>">Accueil</a></li>
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>product/index">Produits</a></li>
            <li class="breadcrumb-item active"><?= htmlspecialchars($product['name']) ?></li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-6">
            <?php if ($product['image']): ?>
            <img src="<?= BASE_URL ?>uploads/<?= $product['image'] ?>" class="img-fluid rounded" alt="<?= htmlspecialchars($product['name']) ?>">
            <?php else: ?>
            <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded" style="height: 400px;">
                <i class="bi bi-image" style="font-size: 5rem;"></i>
            </div>
            <?php endif; ?>
        </div>

        <div class="col-md-6">
            <span class="badge bg-info mb-2"><?= htmlspecialchars($product['category_name']) ?></span>
            <h1><?= htmlspecialchars($product['name']) ?></h1>

            <div class="my-4">
                <h2 class="text-primary"><?= formatPrice($product['price']) ?></h2>
            </div>

            <div class="mb-4">
                <h5>Description</h5>
                <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
            </div>

            <?php if ($product['stock'] > 0): ?>
                <div class="alert alert-success">
                    <i class="bi bi-check-circle"></i> En stock (<?= $product['stock'] ?> disponibles)
                </div>
            <?php else: ?>
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-circle"></i> Stock limité
                </div>
            <?php endif; ?>

            <form action="<?= BASE_URL ?>cart/add" method="POST">
                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                <div class="input-group mb-3" style="max-width: 200px;">
                    <span class="input-group-text">Quantité</span>
                    <input type="number" name="quantity" class="form-control" value="1" min="1" max="<?= $product['stock'] ?>">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-cart-plus"></i> Ajouter au panier
                    </button>
                    <a href="<?= BASE_URL ?>product/index" class="btn btn-outline-secondary btn-lg">
                        <i class="bi bi-arrow-left"></i> Retour
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>
