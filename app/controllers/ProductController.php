<?php
class ProductController {
    private $productModel;
    private $categoryModel;

    public function __construct() {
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

        if (!empty($_GET['category'])) {
            $filters['category_id'] = intval($_GET['category']);
        }

        if (!empty($_GET['search'])) {
            $filters['search'] = sanitize($_GET['search']);
        }

        if (!empty($_GET['min_price'])) {
            $filters['min_price'] = floatval($_GET['min_price']);
        }

        if (!empty($_GET['max_price'])) {
            $filters['max_price'] = floatval($_GET['max_price']);
        }

        $products = $this->productModel->getAll($filters);
        $totalProducts = $this->productModel->count($filters);
        $totalPages = ceil($totalProducts / ITEMS_PER_PAGE);

        $data = [
            'title' => 'Nos Produits',
            'products' => $products,
            'categories' => $this->categoryModel->getAll(true),
            'current_page' => $page,
            'total_pages' => $totalPages,
            'filters' => $filters
        ];

        $this->renderView('product/index', $data);
    }

    public function view($slug) {
        $product = $this->productModel->getBySlug($slug);

        if (!$product) {
            http_response_code(404);
            require_once APP_PATH . 'views/errors/404.php';
            return;
        }

        $data = [
            'title' => $product['name'],
            'product' => $product
        ];

        $this->renderView('product/view', $data);
    }

    public function category($slug) {
        $category = $this->categoryModel->getBySlug($slug);

        if (!$category) {
            http_response_code(404);
            require_once APP_PATH . 'views/errors/404.php';
            return;
        }

        $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
        $offset = ($page - 1) * ITEMS_PER_PAGE;

        $filters = [
            'category_id' => $category['id'],
            'limit' => ITEMS_PER_PAGE,
            'offset' => $offset
        ];

        $products = $this->productModel->getAll($filters);
        $totalProducts = $this->productModel->count($filters);
        $totalPages = ceil($totalProducts / ITEMS_PER_PAGE);

        $data = [
            'title' => $category['name'],
            'category' => $category,
            'products' => $products,
            'current_page' => $page,
            'total_pages' => $totalPages
        ];

        $this->renderView('product/category', $data);
    }

    private function renderView($view, $data = []) {
        extract($data);
        require_once APP_PATH . 'views/' . $view . '.php';
    }
}
