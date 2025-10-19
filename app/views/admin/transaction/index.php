<?php require_once APP_PATH . 'views/admin/layouts/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2">
            <?php require_once APP_PATH . 'views/admin/layouts/sidebar.php'; ?>
        </div>
        <div class="col-md-10">
            <div class="d-flex justify-content-between align-items-center my-4">
                <h1><i class="bi bi-receipt"></i> Gestion des Transactions</h1>
                <a href="<?= ADMIN_URL ?>transaction/export?<?= http_build_query($filters) ?>" class="btn btn-success">
                    <i class="bi bi-download"></i> Exporter CSV
                </a>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Statut</label>
                            <select name="status" class="form-select">
                                <option value="">Tous</option>
                                <option value="pending" <?= (isset($filters['status']) && $filters['status'] == 'pending') ? 'selected' : '' ?>>En attente</option>
                                <option value="finalized" <?= (isset($filters['status']) && $filters['status'] == 'finalized') ? 'selected' : '' ?>>Finalisée</option>
                                <option value="cancelled" <?= (isset($filters['status']) && $filters['status'] == 'cancelled') ? 'selected' : '' ?>>Annulée</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Canal</label>
                            <select name="channel" class="form-select">
                                <option value="">Tous</option>
                                <option value="whatsapp" <?= (isset($filters['channel']) && $filters['channel'] == 'whatsapp') ? 'selected' : '' ?>>WhatsApp</option>
                                <option value="messenger" <?= (isset($filters['channel']) && $filters['channel'] == 'messenger') ? 'selected' : '' ?>>Messenger</option>
                                <option value="email" <?= (isset($filters['channel']) && $filters['channel'] == 'email') ? 'selected' : '' ?>>Email</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Date début</label>
                            <input type="date" name="date_from" class="form-control" value="<?= $filters['date_from'] ?? '' ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Date fin</label>
                            <input type="date" name="date_to" class="form-control" value="<?= $filters['date_to'] ?? '' ?>">
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-filter"></i> Filtrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Date</th>
                                    <th>Client</th>
                                    <th>Montant</th>
                                    <th>Canal</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($transactions)): ?>
                                <tr>
                                    <td colspan="7" class="text-center">Aucune transaction trouvée</td>
                                </tr>
                                <?php else: ?>
                                    <?php foreach ($transactions as $transaction): ?>
                                    <tr>
                                        <td>#<?= $transaction['id'] ?></td>
                                        <td><?= formatDate($transaction['created_at']) ?></td>
                                        <td>
                                            <?= htmlspecialchars($transaction['customer_name']) ?>
                                            <?php if ($transaction['customer_email']): ?>
                                            <br><small class="text-muted"><?= htmlspecialchars($transaction['customer_email']) ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= formatPrice($transaction['total_amount']) ?></td>
                                        <td>
                                            <?php
                                            $channelIcons = [
                                                'whatsapp' => 'whatsapp text-success',
                                                'messenger' => 'messenger text-primary',
                                                'email' => 'envelope'
                                            ];
                                            $icon = $channelIcons[$transaction['channel']] ?? 'chat-dots';
                                            ?>
                                            <i class="bi bi-<?= $icon ?>"></i> <?= ucfirst($transaction['channel']) ?>
                                        </td>
                                        <td>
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
                                        </td>
                                        <td>
                                            <a href="<?= ADMIN_URL ?>transaction/view/<?= $transaction['id'] ?>" class="btn btn-sm btn-primary">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if ($total_pages > 1): ?>
                    <nav class="mt-3">
                        <ul class="pagination justify-content-center">
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?= $i == $current_page ? 'active' : '' ?>">
                                <a class="page-link" href="?page=<?= $i ?><?= !empty($filters['status']) ? '&status=' . $filters['status'] : '' ?><?= !empty($filters['channel']) ? '&channel=' . $filters['channel'] : '' ?>">
                                    <?= $i ?>
                                </a>
                            </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once APP_PATH . 'views/admin/layouts/footer.php'; ?>
