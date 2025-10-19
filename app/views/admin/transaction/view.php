<?php require_once APP_PATH . 'views/admin/layouts/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2">
            <?php require_once APP_PATH . 'views/admin/layouts/sidebar.php'; ?>
        </div>
        <div class="col-md-10">
            <div class="d-flex justify-content-between align-items-center my-4">
                <h1><i class="bi bi-receipt"></i> Transaction #<?= $transaction['id'] ?></h1>
                <a href="<?= ADMIN_URL ?>transaction/index" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Retour
                </a>
            </div>

            <div class="row">
                <div class="col-md-8">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5>Détails de la Transaction</h5>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-sm-4"><strong>Date:</strong></div>
                                <div class="col-sm-8"><?= formatDate($transaction['created_at']) ?></div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4"><strong>Client:</strong></div>
                                <div class="col-sm-8"><?= htmlspecialchars($transaction['customer_name']) ?></div>
                            </div>
                            <?php if ($transaction['customer_email']): ?>
                            <div class="row mb-3">
                                <div class="col-sm-4"><strong>Email:</strong></div>
                                <div class="col-sm-8"><?= htmlspecialchars($transaction['customer_email']) ?></div>
                            </div>
                            <?php endif; ?>
                            <?php if ($transaction['customer_phone']): ?>
                            <div class="row mb-3">
                                <div class="col-sm-4"><strong>Téléphone:</strong></div>
                                <div class="col-sm-8"><?= htmlspecialchars($transaction['customer_phone']) ?></div>
                            </div>
                            <?php endif; ?>
                            <div class="row mb-3">
                                <div class="col-sm-4"><strong>Canal:</strong></div>
                                <div class="col-sm-8"><?= ucfirst($transaction['channel']) ?></div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4"><strong>Statut:</strong></div>
                                <div class="col-sm-8">
                                    <?php
                                    $statusBadges = [
                                        'pending' => 'warning',
                                        'finalized' => 'success',
                                        'cancelled' => 'danger'
                                    ];
                                    $badge = $statusBadges[$transaction['status']] ?? 'secondary';
                                    $statusLabels = [
                                        'pending' => 'En attente',
                                        'finalized' => 'Finalisée',
                                        'cancelled' => 'Annulée'
                                    ];
                                    ?>
                                    <span class="badge bg-<?= $badge ?>"><?= $statusLabels[$transaction['status']] ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h5>Produits Commandés</h5>
                        </div>
                        <div class="card-body">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Produit</th>
                                        <th>Prix</th>
                                        <th>Qté</th>
                                        <th>Sous-total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($items as $item): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($item['product_name']) ?></td>
                                        <td><?= formatPrice($item['price']) ?></td>
                                        <td><?= $item['quantity'] ?></td>
                                        <td><?= formatPrice($item['subtotal']) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="3" class="text-end">TOTAL:</th>
                                        <th><?= formatPrice($transaction['total_amount']) ?></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5>Mettre à Jour le Statut</h5>
                        </div>
                        <div class="card-body">
                            <form action="<?= ADMIN_URL ?>transaction/updateStatus/<?= $transaction['id'] ?>" method="POST">
                                <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">

                                <div class="mb-3">
                                    <label class="form-label">Statut</label>
                                    <select name="status" class="form-select" required>
                                        <option value="pending" <?= $transaction['status'] == 'pending' ? 'selected' : '' ?>>En attente</option>
                                        <option value="finalized" <?= $transaction['status'] == 'finalized' ? 'selected' : '' ?>>Finalisée</option>
                                        <option value="cancelled" <?= $transaction['status'] == 'cancelled' ? 'selected' : '' ?>>Annulée</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Montant Final (si différent)</label>
                                    <input type="number" name="finalized_amount" class="form-control" step="0.01" value="<?= $transaction['finalized_amount'] ?? $transaction['total_amount'] ?>">
                                    <small class="text-muted">Laisser vide pour garder le montant initial</small>
                                </div>

                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-check-circle"></i> Mettre à Jour
                                </button>
                            </form>
                        </div>
                    </div>

                    <?php if ($transaction['finalized_at']): ?>
                    <div class="alert alert-success mt-3">
                        <strong>Finalisée le:</strong><br>
                        <?= formatDate($transaction['finalized_at']) ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once APP_PATH . 'views/admin/layouts/footer.php'; ?>
