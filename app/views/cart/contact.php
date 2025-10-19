<?php require_once APP_PATH . 'views/layouts/header.php'; ?>

<div class="container my-5">
    <h1><i class="bi bi-chat-dots"></i> Finaliser la Commande</h1>
    <hr>

    <div class="row">
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Récapitulatif de la Commande</h5>
                </div>
                <div class="card-body">
                    <?php foreach ($cart_items as $item): ?>
                    <div class="d-flex justify-content-between mb-2">
                        <span><?= htmlspecialchars($item['name']) ?> x <?= $item['quantity'] ?></span>
                        <strong><?= formatPrice($item['price'] * $item['quantity']) ?></strong>
                    </div>
                    <?php endforeach; ?>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <strong>TOTAL</strong>
                        <strong class="text-primary h4"><?= formatPrice($cart_total) ?></strong>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Message à Envoyer</h5>
                </div>
                <div class="card-body">
                    <textarea class="form-control" rows="10" readonly><?= htmlspecialchars($message) ?></textarea>
                    <button class="btn btn-outline-secondary btn-sm mt-2" onclick="navigator.clipboard.writeText(this.previousElementSibling.value)">
                        <i class="bi bi-clipboard"></i> Copier le message
                    </button>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Choisissez votre Canal de Contact</h5>
                </div>
                <div class="card-body">
                    <form action="<?= BASE_URL ?>cart/contact" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Votre Nom *</label>
                            <input type="text" name="customer_name" class="form-control" required value="<?= isLoggedIn() ? htmlspecialchars($_SESSION['user_name']) : '' ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="customer_email" class="form-control" value="<?= isLoggedIn() ? htmlspecialchars($_SESSION['user_email']) : '' ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Téléphone</label>
                            <input type="tel" name="customer_phone" class="form-control">
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Canal de Contact *</label>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="channel" id="whatsapp" value="whatsapp" checked>
                                <label class="form-check-label" for="whatsapp">
                                    <i class="bi bi-whatsapp text-success"></i> WhatsApp
                                </label>
                            </div>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="channel" id="messenger" value="messenger">
                                <label class="form-check-label" for="messenger">
                                    <i class="bi bi-messenger text-primary"></i> Facebook Messenger
                                </label>
                            </div>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="channel" id="email" value="email">
                                <label class="form-check-label" for="email">
                                    <i class="bi bi-envelope"></i> Email
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success btn-lg w-100">
                            <i class="bi bi-send"></i> Envoyer la Demande
                        </button>
                    </form>

                    <div class="mt-3 text-center">
                        <small class="text-muted">
                            Votre demande sera enregistrée et vous serez redirigé vers l'application choisie avec votre message pré-rempli.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>
