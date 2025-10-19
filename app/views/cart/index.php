<?php require_once APP_PATH . 'views/layouts/header.php'; ?>

<div class="container my-5">
    <h1><i class="bi bi-cart3"></i> Mon Panier</h1>
    <hr>

    <?php if (empty($cart_items)): ?>
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> Votre panier est vide
        </div>
        <a href="<?= BASE_URL ?>product/index" class="btn btn-primary">
            <i class="bi bi-arrow-left"></i> Continuer vos achats
        </a>
    <?php else: ?>
        <div class="row">
            <div class="col-lg-8">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Prix</th>
                                <th>Quantité</th>
                                <th>Sous-total</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart_items as $item): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <?php if ($item['image']): ?>
                                        <img src="<?= BASE_URL ?>uploads/<?= $item['image'] ?>" alt="<?= htmlspecialchars($item['name']) ?>" style="width: 60px; height: 60px; object-fit: cover;" class="me-2">
                                        <?php endif; ?>
                                        <span><?= htmlspecialchars($item['name']) ?></span>
                                    </div>
                                </td>
                                <td><?= formatPrice($item['price']) ?></td>
                                <td>
                                    <form action="<?= BASE_URL ?>cart/update" method="POST" class="d-flex" style="width: 120px;">
                                        <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                        <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1" class="form-control form-control-sm me-1">
                                        <button type="submit" class="btn btn-sm btn-primary">
                                            <i class="bi bi-check"></i>
                                        </button>
                                    </form>
                                </td>
                                <td><?= formatPrice($item['price'] * $item['quantity']) ?></td>
                                <td>
                                    <a href="<?= BASE_URL ?>cart/remove/<?= $item['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cet article ?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <a href="<?= BASE_URL ?>product/index" class="btn btn-outline-primary">
                    <i class="bi bi-arrow-left"></i> Continuer vos achats
                </a>
                <a href="<?= BASE_URL ?>cart/clear" class="btn btn-outline-danger" onclick="return confirm('Vider le panier ?')">
                    <i class="bi bi-trash"></i> Vider le panier
                </a>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Récapitulatif</h5>
                        <hr>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Sous-total</span>
                            <strong><?= formatPrice($cart_total) ?></strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Articles</span>
                            <span><?= $cart_count ?></span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total</strong>
                            <strong class="text-primary h4"><?= formatPrice($cart_total) ?></strong>
                        </div>
                        <a href="<?= BASE_URL ?>cart/contact" class="btn btn-success btn-lg w-100">
                            <i class="bi bi-chat-dots"></i> Contacter pour Commander
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>
