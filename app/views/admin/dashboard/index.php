<?php require_once APP_PATH . 'views/admin/layouts/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2">
            <?php require_once APP_PATH . 'views/admin/layouts/sidebar.php'; ?>
        </div>
        <div class="col-md-10">
            <h1 class="my-4"><i class="bi bi-speedometer2"></i> Tableau de Bord</h1>

            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Date de début</label>
                            <input type="date" name="date_from" class="form-control" value="<?= $date_from ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Date de fin</label>
                            <input type="date" name="date_to" class="form-control" value="<?= $date_to ?>">
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-filter"></i> Filtrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h6>Total Transactions</h6>
                            <h2><?= $stats['total_transactions'] ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h6>Ventes Finalisées</h6>
                            <h2><?= $stats['finalized_transactions'] ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <h6>Taux de Conversion</h6>
                            <h2><?= number_format($stats['conversion_rate'], 1) ?>%</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <h6>Chiffre d'Affaires</h6>
                            <h2><?= formatPrice($stats['actual_revenue']) ?></h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5>Performance par Canal</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="channelChart"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5>Évolution des Ventes (30 jours)</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="salesChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5>Statistiques par Canal</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Canal</th>
                                        <th>Contacts</th>
                                        <th>Finalisés</th>
                                        <th>CA Réalisé</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($channel_stats as $stat): ?>
                                    <tr>
                                        <td><?= ucfirst($stat['channel']) ?></td>
                                        <td><?= $stat['count'] ?></td>
                                        <td><?= $stat['finalized_count'] ?></td>
                                        <td><?= formatPrice($stat['finalized_amount'] ?? 0) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5>Top 10 Produits</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Produit</th>
                                        <th>Vendus</th>
                                        <th>CA</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($top_products as $product): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($product['name']) ?></td>
                                        <td><?= $product['total_sold'] ?></td>
                                        <td><?= formatPrice($product['total_revenue']) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const channelData = <?= json_encode($channel_stats) ?>;
const dateData = <?= json_encode($date_stats) ?>;

new Chart(document.getElementById('channelChart'), {
    type: 'doughnut',
    data: {
        labels: channelData.map(d => d.channel),
        datasets: [{
            data: channelData.map(d => d.count),
            backgroundColor: ['#28a745', '#007bff', '#ffc107', '#dc3545']
        }]
    }
});

new Chart(document.getElementById('salesChart'), {
    type: 'line',
    data: {
        labels: dateData.map(d => d.date),
        datasets: [{
            label: 'Transactions',
            data: dateData.map(d => d.count),
            borderColor: '#007bff',
            tension: 0.4
        }, {
            label: 'Finalisées',
            data: dateData.map(d => d.finalized_count),
            borderColor: '#28a745',
            tension: 0.4
        }]
    }
});
</script>

<?php require_once APP_PATH . 'views/admin/layouts/footer.php'; ?>
