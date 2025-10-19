<?php require_once APP_PATH . 'views/layouts/header.php'; ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body text-center">
                    <i class="bi bi-check-circle text-success" style="font-size: 4rem;"></i>
                    <h1 class="mt-3">Demande Envoyée !</h1>
                    <p class="text-muted">Votre demande de commande a été enregistrée avec succès.</p>

                    <div class="alert alert-info">
                        <strong>Prochaine étape :</strong> Cliquez sur le bouton ci-dessous pour contacter le vendeur via <?= ucfirst($channel) ?> avec votre message pré-rempli.
                    </div>

                    <a href="<?= $link ?>" target="_blank" class="btn btn-success btn-lg">
                        <?php if ($channel === 'whatsapp'): ?>
                            <i class="bi bi-whatsapp"></i> Ouvrir WhatsApp
                        <?php elseif ($channel === 'messenger'): ?>
                            <i class="bi bi-messenger"></i> Ouvrir Messenger
                        <?php elseif ($channel === 'email'): ?>
                            <i class="bi bi-envelope"></i> Ouvrir Email
                        <?php endif; ?>
                    </a>

                    <div class="mt-3">
                        <a href="<?= BASE_URL ?>" class="btn btn-secondary">Retour à l'accueil</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>
