<?php
class Cart {
    private $db;
    private $productModel;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
        $this->productModel = new Product();

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    public function add($productId, $quantity = 1) {
        $product = $this->productModel->getById($productId);

        if (!$product || $product['active'] != 1) {
            return false;
        }

        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$productId] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'quantity' => $quantity
            ];
        }

        return true;
    }

    public function update($productId, $quantity) {
        if ($quantity <= 0) {
            return $this->remove($productId);
        }

        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId]['quantity'] = $quantity;
            return true;
        }

        return false;
    }

    public function remove($productId) {
        if (isset($_SESSION['cart'][$productId])) {
            unset($_SESSION['cart'][$productId]);
            return true;
        }
        return false;
    }

    public function clear() {
        $_SESSION['cart'] = [];
    }

    public function getItems() {
        return $_SESSION['cart'] ?? [];
    }

    public function getCount() {
        $count = 0;
        foreach ($this->getItems() as $item) {
            $count += $item['quantity'];
        }
        return $count;
    }

    public function getTotal() {
        $total = 0;
        foreach ($this->getItems() as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return $total;
    }

    public function isEmpty() {
        return empty($_SESSION['cart']);
    }

    public function generateMessageText() {
        if ($this->isEmpty()) {
            return '';
        }

        $message = "Bonjour, je souhaite commander les produits suivants :\n\n";

        foreach ($this->getItems() as $item) {
            $subtotal = $item['price'] * $item['quantity'];
            $message .= "• {$item['name']}\n";
            $message .= "  Quantité: {$item['quantity']}\n";
            $message .= "  Prix unitaire: " . formatPrice($item['price']) . "\n";
            $message .= "  Sous-total: " . formatPrice($subtotal) . "\n\n";
        }

        $message .= "TOTAL: " . formatPrice($this->getTotal()) . "\n\n";
        $message .= "Merci de me confirmer la disponibilité.";

        return $message;
    }

    public function getWhatsAppLink() {
        $message = $this->generateMessageText();
        $encodedMessage = urlencode($message);
        return "https://wa.me/" . WHATSAPP_NUMBER . "?text=" . $encodedMessage;
    }

    public function getMessengerLink() {
        return "https://m.me/" . FB_PAGE_ID;
    }

    public function getEmailLink() {
        $message = $this->generateMessageText();
        $subject = "Demande de commande - " . APP_NAME;
        return "mailto:" . CONTACT_EMAIL . "?subject=" . urlencode($subject) . "&body=" . urlencode($message);
    }
}
