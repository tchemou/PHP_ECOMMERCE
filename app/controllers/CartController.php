<?php
class CartController {
    private $cart;

    public function __construct() {
        $this->cart = new Cart();
    }

    public function index() {
        $data = [
            'title' => 'Mon Panier',
            'cart_items' => $this->cart->getItems(),
            'cart_total' => $this->cart->getTotal(),
            'cart_count' => $this->cart->getCount()
        ];

        $this->view('cart/index', $data);
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('product/index');
            return;
        }

        $productId = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
        $quantity = isset($_POST['quantity']) ? max(1, intval($_POST['quantity'])) : 1;

        if ($this->cart->add($productId, $quantity)) {
            $_SESSION['success_message'] = 'Produit ajouté au panier';
        } else {
            $_SESSION['error_message'] = 'Impossible d\'ajouter le produit';
        }

        if (!empty($_POST['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'cart_count' => $this->cart->getCount(),
                'cart_total' => $this->cart->getTotal()
            ]);
            exit;
        }

        if (!empty($_SERVER['HTTP_REFERER'])) {
            header('Location: ' . $_SERVER['HTTP_REFERER']);
        } else {
            redirect('cart/index');
        }
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('cart/index');
            return;
        }

        $productId = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
        $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 0;

        $this->cart->update($productId, $quantity);

        if (!empty($_POST['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'cart_count' => $this->cart->getCount(),
                'cart_total' => $this->cart->getTotal()
            ]);
            exit;
        }

        redirect('cart/index');
    }

    public function remove($productId) {
        $this->cart->remove($productId);

        if (!empty($_GET['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'cart_count' => $this->cart->getCount(),
                'cart_total' => $this->cart->getTotal()
            ]);
            exit;
        }

        redirect('cart/index');
    }

    public function clear() {
        $this->cart->clear();
        redirect('cart/index');
    }

    public function contact() {
        if ($this->cart->isEmpty()) {
            $_SESSION['error_message'] = 'Votre panier est vide';
            redirect('cart/index');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $channel = isset($_POST['channel']) ? sanitize($_POST['channel']) : 'whatsapp';
            $customerName = isset($_POST['customer_name']) ? sanitize($_POST['customer_name']) : 'Client';
            $customerEmail = isset($_POST['customer_email']) ? sanitize($_POST['customer_email']) : null;
            $customerPhone = isset($_POST['customer_phone']) ? sanitize($_POST['customer_phone']) : null;

            $transactionModel = new Transaction();
            $transactionData = [
                'user_id' => $_SESSION['user_id'] ?? null,
                'customer_name' => $customerName,
                'customer_email' => $customerEmail,
                'customer_phone' => $customerPhone,
                'total_amount' => $this->cart->getTotal(),
                'channel' => $channel
            ];

            try {
                $transactionId = $transactionModel->create($transactionData, $this->cart->getItems());

                $link = '';
                switch ($channel) {
                    case 'whatsapp':
                        $link = $this->cart->getWhatsAppLink();
                        break;
                    case 'messenger':
                        $link = $this->cart->getMessengerLink();
                        break;
                    case 'email':
                        $link = $this->cart->getEmailLink();
                        break;
                }

                $this->cart->clear();

                $data = [
                    'title' => 'Demande Envoyée',
                    'link' => $link,
                    'channel' => $channel
                ];

                $this->view('cart/success', $data);
                return;

            } catch (Exception $e) {
                $_SESSION['error_message'] = 'Une erreur est survenue lors de l\'enregistrement';
                redirect('cart/contact');
            }

            return;
        }

        $data = [
            'title' => 'Finaliser la Commande',
            'cart_items' => $this->cart->getItems(),
            'cart_total' => $this->cart->getTotal(),
            'whatsapp_link' => $this->cart->getWhatsAppLink(),
            'messenger_link' => $this->cart->getMessengerLink(),
            'email_link' => $this->cart->getEmailLink(),
            'message' => $this->cart->generateMessageText()
        ];

        $this->view('cart/contact', $data);
    }

    private function view($view, $data = []) {
        extract($data);
        require_once APP_PATH . 'views/' . $view . '.php';
    }
}
