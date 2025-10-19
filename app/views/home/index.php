<?php require_once APP_PATH . 'views/layouts/header.php'; ?>

<div class="container my-5">
    <div class="jumbotron bg-light p-5 rounded position-relative">
        <div class="jumbotron-overlay"></div>
        <div class="jumbotron-content position-relative">
            <h1 class="display-3 fw-bold text-shadow-strong">Bienvenue sur <?= APP_NAME ?></h1>
            <p class="lead fs-4">Découvrez notre sélection de produits de qualité</p>
            <hr class="my-4">
            <a class="btn btn-primary btn-lg px-5 py-3" href="<?= BASE_URL ?>product/index" role="button">
                <i class="bi bi-grid"></i> Voir tous les produits
            </a>
        </div>
    </div>

    <?php if (!empty($categories)): ?>
    <section class="my-5 position-relative categories-section">
        <!-- Background avec images qui défilent -->
        <div class="scrolling-background">
            <div class="scroll-container">
                <div class="scroll-images">
                    <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400" alt="Product 1">
                    <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400" alt="Product 2">
                    <img src="https://images.unsplash.com/photo-1572635196237-14b3f281503f?w=400" alt="Product 3">
                    <img src="https://images.unsplash.com/photo-1560343090-f0409e92791a?w=400" alt="Product 4">
                    <img src="https://images.unsplash.com/photo-1491553895911-0055eca6402d?w=400" alt="Product 5">
                    <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400" alt="Product 6">
                    <img src="https://images.unsplash.com/photo-1600185365926-3a2ce3cdb9eb?w=400" alt="Product 7">
                    <!-- Duplicate pour boucle infinie -->
                    <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400" alt="Product 1">
                    <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400" alt="Product 2">
                    <img src="https://images.unsplash.com/photo-1572635196237-14b3f281503f?w=400" alt="Product 3">
                    <img src="https://images.unsplash.com/photo-1560343090-f0409e92791a?w=400" alt="Product 4">
                    <img src="https://images.unsplash.com/photo-1491553895911-0055eca6402d?w=400" alt="Product 5">
                    <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400" alt="Product 6">
                    <img src="https://images.unsplash.com/photo-1600185365926-3a2ce3cdb9eb?w=400" alt="Product 7">
                </div>
            </div>
        </div>

        <div class="position-relative content-overlay">
            <h2 class="mb-4 text-white text-center py-3 px-4 bg-dark bg-opacity-75 rounded d-inline-block">Catégories</h2>
            <div class="row g-3">
                <?php foreach ($categories as $category): ?>
                <div class="col-md-3 col-sm-6">
                    <a href="<?= BASE_URL ?>product/category/<?= $category['slug'] ?>" class="text-decoration-none">
                        <div class="card h-100 hover-shadow category-card bg-black-gold">
                            <div class="card-body text-center">
                                <h5 class="card-title text-gold"><?= htmlspecialchars($category['name']) ?></h5>
                                <p class="text-gold-muted"><?= $category['product_count'] ?> produits</p>
                            </div>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <?php if (!empty($featured_products)): ?>
    <section class="my-5">
        <h2 class="mb-4">Produits Vedettes</h2>
        <div class="row g-4">
            <?php foreach ($featured_products as $product): ?>
            <div class="col-md-4 col-sm-6">
                <div class="card h-100">
                    <?php if ($product['image']): ?>
                    <img src="<?= BASE_URL ?>uploads/<?= $product['image'] ?>" class="card-img-top" alt="<?= htmlspecialchars($product['name']) ?>" style="height: 200px; object-fit: cover;">
                    <?php else: ?>
                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="bi bi-image" style="font-size: 3rem;"></i>
                    </div>
                    <?php endif; ?>
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                        <p class="card-text text-truncate"><?= htmlspecialchars($product['description']) ?></p>
                        <p class="h4 text-primary"><?= formatPrice($product['price']) ?></p>
                    </div>
                    <div class="card-footer bg-white">
                        <div class="d-flex gap-2">
                            <a href="<?= BASE_URL ?>product/view/<?= $product['slug'] ?>" class="btn btn-outline-primary flex-fill">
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
    </section>
    <?php endif; ?>
</div>

<style>
/* Jumbotron avec titre bien visible */
.jumbotron {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 400px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    box-shadow: 0 10px 40px rgba(0,0,0,0.3);
}

.jumbotron-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: radial-gradient(circle at 30% 50%, rgba(255,255,255,0.1) 0%, transparent 50%);
    animation: moveOverlay 10s ease-in-out infinite;
}

@keyframes moveOverlay {
    0%, 100% { transform: translate(0, 0); }
    50% { transform: translate(50px, 30px); }
}

.jumbotron-content {
    z-index: 2;
    text-align: center;
}

.display-3 {
    color: #ffffff !important;
    font-weight: 900 !important;
    letter-spacing: 2px;
    text-transform: uppercase;
    animation: fadeInScale 1s ease-out;
    text-shadow: 
        0 0 10px rgba(255,255,255,0.5),
        0 0 20px rgba(255,255,255,0.3),
        0 5px 30px rgba(0,0,0,0.5),
        0 10px 50px rgba(0,0,0,0.3);
}

@keyframes fadeInScale {
    0% { 
        opacity: 0; 
        transform: scale(0.8) translateY(30px); 
    }
    100% { 
        opacity: 1; 
        transform: scale(1) translateY(0); 
    }
}

.lead {
    color: #f0f0f0 !important;
    font-weight: 500;
    animation: fadeInUp 1.5s ease-out 0.3s backwards;
    text-shadow: 0 2px 10px rgba(0,0,0,0.3);
}

@keyframes fadeInUp {
    0% { 
        opacity: 0; 
        transform: translateY(20px); 
    }
    100% { 
        opacity: 1; 
        transform: translateY(0); 
    }
}

.jumbotron hr {
    border-color: rgba(255,255,255,0.5);
    opacity: 1;
    animation: expandHr 1s ease-out 0.5s backwards;
}

@keyframes expandHr {
    0% { width: 0; opacity: 0; }
    100% { width: 100%; opacity: 1; }
}

.jumbotron .btn-primary {
    animation: fadeInUp 1.5s ease-out 0.7s backwards;
    background: #ffffff;
    color: #667eea;
    border: none;
    font-weight: 700;
    box-shadow: 0 5px 20px rgba(0,0,0,0.3);
}

.jumbotron .btn-primary:hover {
    background: #f0f0f0;
    transform: scale(1.1) translateY(-3px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.4);
}

/* Section catégories avec background défilant */
.categories-section {
    padding: 60px 0;
    min-height: 500px;
}

.scrolling-background {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    overflow: hidden;
    z-index: 0;
}

.scroll-container {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(102,126,234,0.9) 0%, rgba(118,75,162,0.9) 100%);
}

.scroll-images {
    display: flex;
    width: fit-content;
    animation: scrollLeft 30s linear infinite;
    opacity: 0.3;
}

.scroll-images img {
    width: 300px;
    height: 400px;
    object-fit: cover;
    margin-right: 20px;
    border-radius: 10px;
    filter: grayscale(50%) brightness(0.7);
    transition: all 0.3s ease;
}

@keyframes scrollLeft {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}

.content-overlay {
    z-index: 1;
}

.categories-section h2 {
    font-weight: 800;
    font-size: 2.5rem;
    letter-spacing: 1px;
    text-shadow: 0 3px 10px rgba(0,0,0,0.5);
    animation: fadeInDown 1s ease-out;
}

@keyframes fadeInDown {
    0% { 
        opacity: 0; 
        transform: translateY(-30px); 
    }
    100% { 
        opacity: 1; 
        transform: translateY(0); 
    }
}

/* ========== CATÉGORIES NOIR ET OR ========== */
.bg-black-gold {
    background: #000000 !important;
    border: 3px solid #FFD700 !important;
    box-shadow: 0 5px 20px rgba(255, 215, 0, 0.3) !important;
    backdrop-filter: blur(10px) !important;
}

.bg-black-gold:hover {
    background: #FFD700 !important;
    border-color: #000000 !important;
    box-shadow: 0 10px 40px rgba(255, 215, 0, 0.6) !important;
    transform: translateY(-15px) scale(1.08) !important;
}

.text-gold {
    color: #FFD700 !important;
    font-weight: 700 !important;
    text-shadow: 0 0 10px rgba(255, 215, 0, 0.5) !important;
}

.bg-black-gold:hover .text-gold {
    color: #000000 !important;
    text-shadow: 0 2px 5px rgba(0, 0, 0, 0.3) !important;
}

.text-gold-muted {
    color: #FFD700 !important;
    font-weight: 500 !important;
}

.bg-black-gold:hover .text-gold-muted {
    color: #1a1a1a !important;
    font-weight: 600 !important;
}

/* Animation brillante pour l'or */
@keyframes goldShine {
    0%, 100% { text-shadow: 0 0 10px rgba(255, 215, 0, 0.5); }
    50% { text-shadow: 0 0 20px rgba(255, 215, 0, 0.8), 0 0 30px rgba(255, 215, 0, 0.6); }
}

.bg-black-gold:hover .text-gold {
    animation: goldShine 2s ease-in-out infinite;
}

/* Smooth hover effects for cards */
.card {
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    overflow: hidden;
}

.card::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.5s;
    z-index: 1;
}

.card:hover::before {
    left: 100%;
}

.card:hover {
    transform: translateY(-15px) scale(1.03);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
}

/* Staggered animation for category and product cards */
.card {
    opacity: 0;
    animation: slideIn 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
}

.card:nth-child(1) { animation-delay: 0.1s; }
.card:nth-child(2) { animation-delay: 0.2s; }
.card:nth-child(3) { animation-delay: 0.3s; }
.card:nth-child(4) { animation-delay: 0.4s; }
.card:nth-child(5) { animation-delay: 0.5s; }
.card:nth-child(6) { animation-delay: 0.6s; }
.card:nth-child(7) { animation-delay: 0.7s; }
.card:nth-child(8) { animation-delay: 0.8s; }
.card:nth-child(9) { animation-delay: 0.9s; }

@keyframes slideIn {
    0% { 
        opacity: 0; 
        transform: translateY(40px) scale(0.9);
    }
    100% { 
        opacity: 1; 
        transform: translateY(0) scale(1);
    }
}
</style>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>