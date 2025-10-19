    <footer class="bg-dark text-white mt-5 py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5><i class="bi bi-shop"></i> <?= APP_NAME ?></h5>
                    <p>Votre boutique en ligne de confiance</p>
                </div>
                <div class="col-md-4">
                    <h5>Liens Rapides</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?= BASE_URL ?>" class="text-white-50">Accueil</a></li>
                        <li><a href="<?= BASE_URL ?>product/index" class="text-white-50">Produits</a></li>
                        <li><a href="<?= BASE_URL ?>cart/index" class="text-white-50">Panier</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Contact</h5>
                    <p class="text-white-50">
                        <i class="bi bi-whatsapp"></i> WhatsApp<br>
                        <i class="bi bi-messenger"></i> Messenger<br>
                        <i class="bi bi-envelope"></i> <?= CONTACT_EMAIL ?>
                    </p>
                </div>
            </div>
            <hr class="bg-white">
            <div class="text-center">
                <p>&copy; <?= date('Y') ?> <?= APP_NAME ?>. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= BASE_URL ?>js/app.js"></script>
</body>
</html>
