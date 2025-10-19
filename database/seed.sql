USE ecommerce_db;

-- Insertion de l'utilisateur admin (mot de passe: Admin123!)
INSERT INTO users (name, email, password, role) VALUES
('Administrateur', 'admin@shop.com', '$2y$10$KsklPUE5koqRS4WuSS6xDe4mb5TavMlZs9FstsWyojJtiGzZK3y0K', 'admin');

-- Insertion des catégories
INSERT INTO categories (name, slug, description, active) VALUES
('Électronique', 'electronique', 'Produits électroniques et high-tech', 1),
('Mode', 'mode', 'Vêtements et accessoires', 1),
('Maison', 'maison', 'Décoration et équipement maison', 1),
('Sport', 'sport', 'Articles de sport et fitness', 1),
('Livres', 'livres', 'Livres et magazines', 1);

-- Insertion de produits d'exemple
INSERT INTO products (category_id, name, slug, description, price, stock, active, featured) VALUES
(1, 'Smartphone XYZ Pro', 'smartphone-xyz-pro', 'Smartphone dernière génération avec écran AMOLED 6.5 pouces', 599.99, 50, 1, 1),
(1, 'Écouteurs Bluetooth Premium', 'ecouteurs-bluetooth-premium', 'Écouteurs sans fil avec réduction de bruit active', 149.99, 100, 1, 1),
(1, 'Montre Connectée Sport', 'montre-connectee-sport', 'Montre intelligente avec suivi fitness et GPS', 249.99, 75, 1, 0),
(2, 'T-Shirt Premium Coton Bio', 'tshirt-premium-coton-bio', 'T-shirt confortable en coton biologique', 29.99, 200, 1, 0),
(2, 'Jean Slim Fit Bleu', 'jean-slim-fit-bleu', 'Jean moderne coupe slim en denim stretch', 79.99, 150, 1, 1),
(2, 'Sneakers Urban Style', 'sneakers-urban-style', 'Baskets tendance pour un look urbain', 89.99, 80, 1, 0),
(3, 'Lampe Design LED', 'lampe-design-led', 'Lampe de bureau au design moderne avec variateur', 49.99, 60, 1, 0),
(3, 'Coussin Déco Velours', 'coussin-deco-velours', 'Coussin décoratif en velours doux 45x45cm', 24.99, 120, 1, 0),
(4, 'Tapis de Yoga Premium', 'tapis-yoga-premium', 'Tapis de yoga antidérapant épaisseur 6mm', 39.99, 90, 1, 1),
(4, 'Haltères Réglables 20kg', 'halteres-reglables-20kg', 'Set d\'haltères ajustables pour musculation', 129.99, 40, 1, 0),
(5, 'Roman Best-Seller 2024', 'roman-bestseller-2024', 'Le roman le plus vendu de l\'année', 19.99, 200, 1, 0),
(5, 'Guide Développement Personnel', 'guide-developpement-personnel', 'Livre de développement personnel pour réussir', 24.99, 150, 1, 0);

-- Insertion de paramètres par défaut
INSERT INTO settings (setting_key, setting_value) VALUES
('site_name', 'Ma Boutique E-Commerce'),
('whatsapp_number', '33612345678'),
('facebook_page_id', 'votre-page-id'),
('contact_email', 'contact@shop.com'),
('currency_symbol', '€'),
('tax_rate', '0.20');
