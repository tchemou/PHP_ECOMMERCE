<?php
class ProductController {
    private $productModel;
    private $categoryModel;

    public function __construct() {
        if (!isAdmin()) {
            redirect('auth/login');
            exit;
        }

        $this->productModel = new Product();
        $this->categoryModel = new Category();
    }

    public function index() {
        $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
        $offset = ($page - 1) * ITEMS_PER_PAGE;

        $filters = [
            'limit' => ITEMS_PER_PAGE,
            'offset' => $offset
        ];

        $products = $this->productModel->getAll($filters);
        $totalProducts = $this->productModel->count($filters);
        $totalPages = ceil($totalProducts / ITEMS_PER_PAGE);

        $data = [
            'title' => 'Gestion des Produits',
            'products' => $products,
            'current_page' => $page,
            'total_pages' => $totalPages
        ];

        $this->view('admin/product/index', $data);
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                $_SESSION['error_message'] = 'Token CSRF invalide';
                redirect('admin/product/create');
                return;
            }

            $productData = [
                'category_id' => intval($_POST['category_id']),
                'name' => sanitize($_POST['name']),
                'description' => sanitize($_POST['description']),
                'price' => floatval($_POST['price']),
                'stock' => intval($_POST['stock']),
                'active' => isset($_POST['active']) ? 1 : 0,
                'featured' => isset($_POST['featured']) ? 1 : 0,
                'image' => $this->handleImageUpload()
            ];

            if ($this->productModel->create($productData)) {
                $_SESSION['success_message'] = 'Produit créé avec succès';
                redirect('admin/product/index');
                return;
            } else {
                $_SESSION['error_message'] = 'Erreur lors de la création';
            }
        }

        $data = [
            'title' => 'Créer un Produit',
            'categories' => $this->categoryModel->getAll(),
            'csrf_token' => generateCSRFToken()
        ];

        $this->view('admin/product/create', $data);
    }

    public function edit($id) {
        $product = $this->productModel->getById($id);

        if (!$product) {
            $_SESSION['error_message'] = 'Produit introuvable';
            redirect('admin/product/index');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                $_SESSION['error_message'] = 'Token CSRF invalide';
                redirect('admin/product/edit/' . $id);
                return;
            }

            $image = $this->handleImageUpload();

            $productData = [
                'category_id' => intval($_POST['category_id']),
                'name' => sanitize($_POST['name']),
                'description' => sanitize($_POST['description']),
                'price' => floatval($_POST['price']),
                'stock' => intval($_POST['stock']),
                'active' => isset($_POST['active']) ? 1 : 0,
                'featured' => isset($_POST['featured']) ? 1 : 0,
                'image' => $image ? $image : $product['image']
            ];

            if ($this->productModel->update($id, $productData)) {
                $_SESSION['success_message'] = 'Produit mis à jour';
                redirect('admin/product/index');
                return;
            } else {
                $_SESSION['error_message'] = 'Erreur lors de la mise à jour';
            }
        }

        $data = [
            'title' => 'Modifier le Produit',
            'product' => $product,
            'categories' => $this->categoryModel->getAll(),
            'csrf_token' => generateCSRFToken()
        ];

        $this->view('admin/product/edit', $data);
    }

    public function delete($id) {
        if (!verifyCSRFToken($_GET['csrf_token'] ?? '')) {
            $_SESSION['error_message'] = 'Token CSRF invalide';
            redirect('admin/product/index');
            return;
        }

        if ($this->productModel->delete($id)) {
            $_SESSION['success_message'] = 'Produit supprimé';
        } else {
            $_SESSION['error_message'] = 'Erreur lors de la suppression';
        }

        redirect('admin/product/index');
    }

    private function handleImageUpload() {
        if (empty($_FILES['image']['name'])) {
            return null;
        }

        $file = $_FILES['image'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        if ($file['size'] > MAX_FILE_SIZE) {
            $_SESSION['error_message'] = 'Fichier trop volumineux';
            return null;
        }

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($extension, ALLOWED_EXTENSIONS)) {
            $_SESSION['error_message'] = 'Format de fichier non autorisé';
            return null;
        }

        $filename = uniqid() . '.' . $extension;
        $destination = UPLOAD_PATH . $filename;

        if (!is_dir(UPLOAD_PATH)) {
            mkdir(UPLOAD_PATH, 0755, true);
        }

        if (move_uploaded_file($file['tmp_name'], $destination)) {
            return $filename;
        }

        return null;
    }

    private function view($view, $data = []) {
        extract($data);
        require_once APP_PATH . 'views/' . $view . '.php';
    }
}
