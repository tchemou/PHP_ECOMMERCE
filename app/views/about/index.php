<?php require_once APP_PATH . 'views/layouts/header.php'; ?>

<div class="container my-5">
    <!-- En-tête avec titre -->
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold mb-3">À propos de nous</h1>
        <p class="lead text-muted">Découvrez notre passion pour l'excellence</p>
    </div>

    <!-- Section principale avec image et texte -->
    <div class="row align-items-center mb-5">
       
        <div class="col-md-6">
            <h2 class="h3 mb-4">Bienvenue sur <?= APP_NAME ?></h2>
            <p class="mb-3">
                Votre boutique en ligne de confiance, spécialisée dans la distribution 
                de produits d'exception. Nous proposons une sélection rigoureuse de 
                spiritueux premium et de produits de qualité supérieure pour satisfaire 
                les connaisseurs les plus exigeants.
            </p>
            <p class="mb-3">
                Depuis notre création, nous nous engageons à offrir à nos clients une 
                expérience d'achat incomparable, alliant authenticité, qualité et service 
                personnalisé.
            </p>
        </div>
    </div>

    <!-- Section valeurs -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" class="bi bi-shield-check text-primary" viewBox="0 0 16 16">
                            <path d="M5.338 1.59a61.44 61.44 0 0 0-2.837.856.481.481 0 0 0-.328.39c-.554 4.157.726 7.19 2.253 9.188a10.725 10.725 0 0 0 2.287 2.233c.346.244.652.42.893.533.12.057.218.095.293.118a.55.55 0 0 0 .101.025.615.615 0 0 0 .1-.025c.076-.023.174-.061.294-.118.24-.113.547-.29.893-.533a10.726 10.726 0 0 0 2.287-2.233c1.527-1.997 2.807-5.031 2.253-9.188a.48.48 0 0 0-.328-.39c-.651-.213-1.75-.56-2.837-.855C9.552 1.29 8.531 1.067 8 1.067c-.53 0-1.552.223-2.662.524zM5.072.56C6.157.265 7.31 0 8 0s1.843.265 2.928.56c1.11.3 2.229.655 2.887.87a1.54 1.54 0 0 1 1.044 1.262c.596 4.477-.787 7.795-2.465 9.99a11.775 11.775 0 0 1-2.517 2.453 7.159 7.159 0 0 1-1.048.625c-.28.132-.581.24-.829.24s-.548-.108-.829-.24a7.158 7.158 0 0 1-1.048-.625 11.777 11.777 0 0 1-2.517-2.453C1.928 10.487.545 7.169 1.141 2.692A1.54 1.54 0 0 1 2.185 1.43 62.456 62.456 0 0 1 5.072.56z"/>
                            <path d="M10.854 5.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 7.793l2.646-2.647a.5.5 0 0 1 .708 0z"/>
                        </svg>
                    </div>
                    <h3 class="h5 mb-3">Qualité garantie</h3>
                    <p class="text-muted mb-0">
                        Nous sélectionnons rigoureusement nos produits pour vous garantir 
                        une qualité irréprochable et une authenticité certifiée.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" class="bi bi-truck text-primary" viewBox="0 0 16 16">
                            <path d="M0 3.5A1.5 1.5 0 0 1 1.5 2h9A1.5 1.5 0 0 1 12 3.5V5h1.02a1.5 1.5 0 0 1 1.17.563l1.481 1.85a1.5 1.5 0 0 1 .329.938V10.5a1.5 1.5 0 0 1-1.5 1.5H14a2 2 0 1 1-4 0H5a2 2 0 1 1-3.998-.085A1.5 1.5 0 0 1 0 10.5v-7zm1.294 7.456A1.999 1.999 0 0 1 4.732 11h5.536a2.01 2.01 0 0 1 .732-.732V3.5a.5.5 0 0 0-.5-.5h-9a.5.5 0 0 0-.5.5v7a.5.5 0 0 0 .294.456zM12 10a2 2 0 0 1 1.732 1h.768a.5.5 0 0 0 .5-.5V8.35a.5.5 0 0 0-.11-.312l-1.48-1.85A.5.5 0 0 0 13.02 6H12v4zm-9 1a1 1 0 1 0 0 2 1 1 0 0 0 0-2zm9 0a1 1 0 1 0 0 2 1 1 0 0 0 0-2z"/>
                        </svg>
                    </div>
                    <h3 class="h5 mb-3">Livraison rapide</h3>
                    <p class="text-muted mb-0">
                        Profitez d'une livraison rapide et sécurisée partout où vous vous 
                        trouvez. Vos commandes sont traitées avec soin.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" class="bi bi-headset text-primary" viewBox="0 0 16 16">
                            <path d="M8 1a5 5 0 0 0-5 5v1h1a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V6a6 6 0 1 1 12 0v6a2.5 2.5 0 0 1-2.5 2.5H9.366a1 1 0 0 1-.866.5h-1a1 1 0 1 1 0-2h1a1 1 0 0 1 .866.5H11.5A1.5 1.5 0 0 0 13 12h-1a1 1 0 0 1-1-1V8a1 1 0 0 1 1-1h1V6a5 5 0 0 0-5-5z"/>
                        </svg>
                    </div>
                    <h3 class="h5 mb-3">Service client</h3>
                    <p class="text-muted mb-0">
                        Notre équipe est à votre écoute pour répondre à toutes vos questions 
                        et vous accompagner dans votre expérience d'achat.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Section mission -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 bg-light">
                <div class="card-body p-5">
                    <h2 class="h3 mb-4 text-center">Notre mission</h2>
                    <p class="text-center mb-4">
                        Notre mission est de vous offrir une expérience d'achat simple, rapide et sécurisée. 
                        Nous nous efforçons de dépasser vos attentes à chaque commande en combinant :
                    </p>
                    <div class="row text-center">
                        <div class="col-md-3 mb-3">
                            <strong>🎯 Sélection rigoureuse</strong>
                        </div>
                        <div class="col-md-3 mb-3">
                            <strong>💳 Paiement sécurisé</strong>
                        </div>
                        <div class="col-md-3 mb-3">
                            <strong>📦 Emballage soigné</strong>
                        </div>
                        <div class="col-md-3 mb-3">
                            <strong>🤝 Service personnalisé</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Call to action -->
<div class="text-center mt-5">
    <p class="lead mb-4">Vous avez des questions ?</p>
    <div class="d-flex justify-content-center gap-3 flex-wrap">
        <a href="sms:0780762654?body=Bonjour,%20je%20souhaite%20obtenir%20des%20informations%20sur%20vos%20produits." 
           class="btn btn-success btn-lg">
            <i class="bi bi-chat-dots-fill"></i> Envoyer un SMS
        </a>
        <a href="tel:0780762654" 
           class="btn btn-primary btn-lg">
            <i class="bi bi-telephone-fill"></i> Appeler
        </a>
    </div>
</div>