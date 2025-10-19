<?php
class CategoryController {
    private $categoryModel;

    public function __construct() {
        if (!isAdmin()) {
            redirect('auth/login');
            exit;
        }

        $this->categoryModel = new Category();
    }

    public function index() {
        $categories = $this->categoryModel->getAll();

        $data = [
            'title' => 'Gestion des Catégories',
            'categories' => $categories
        ];

        $this->view('admin/category/index', $data);
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                $_SESSION['error_message'] = 'Token CSRF invalide';
                redirect('admin/category/create');
                return;
            }

            $categoryData = [
                'name' => sanitize($_POST['name']),
                'description' => sanitize($_POST['description']),
                'image' => $this->handleImageUpload(),
                'active' => isset($_POST['active']) ? 1 : 0
            ];

            if ($this->categoryModel->create($categoryData)) {
                $_SESSION['success_message'] = 'Catégorie créée avec succès';
                redirect('admin/category/index');
                return;
            } else {
                $_SESSION['error_message'] = 'Erreur lors de la création';
            }
        }

        $data = [
            'title' => 'Créer une Catégorie',
            'csrf_token' => generateCSRFToken()
        ];

        $this->view('admin/category/create', $data);
    }

    public function edit($id) {
        $category = $this->categoryModel->getById($id);

        if (!$category) {
            $_SESSION['error_message'] = 'Catégorie introuvable';
            redirect('admin/category/index');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                $_SESSION['error_message'] = 'Token CSRF invalide';
                redirect('admin/category/edit/' . $id);
                return;
            }

            $image = $this->handleImageUpload();

            $categoryData = [
                'name' => sanitize($_POST['name']),
                'description' => sanitize($_POST['description']),
                'image' => $image ? $image : $category['image'],
                'active' => isset($_POST['active']) ? 1 : 0
            ];

            if ($this->categoryModel->update($id, $categoryData)) {
                $_SESSION['success_message'] = 'Catégorie mise à jour';
                redirect('admin/category/index');
                return;
            } else {
                $_SESSION['error_message'] = 'Erreur lors de la mise à jour';
            }
        }

        $data = [
            'title' => 'Modifier la Catégorie',
            'category' => $category,
            'csrf_token' => generateCSRFToken()
        ];

        $this->view('admin/category/edit', $data);
    }

    public function delete($id) {
        if (!verifyCSRFToken($_GET['csrf_token'] ?? '')) {
            $_SESSION['error_message'] = 'Token CSRF invalide';
            redirect('admin/category/index');
            return;
        }

        if ($this->categoryModel->delete($id)) {
            $_SESSION['success_message'] = 'Catégorie supprimée';
        } else {
            $_SESSION['error_message'] = 'Erreur lors de la suppression';
        }

        redirect('admin/category/index');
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
