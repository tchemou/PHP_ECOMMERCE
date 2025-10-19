<?php
class HomeController {
    private $productModel;
    private $categoryModel;

    public function __construct() {
        $this->productModel = new Product();
        $this->categoryModel = new Category();
    }

    public function index() {
        $data = [
            'title' => 'Accueil',
            'featured_products' => $this->productModel->getFeatured(6),
            'categories' => $this->categoryModel->getWithProductCount()
        ];

        $this->view('home/index', $data);
    }

    private function view($view, $data = []) {
        extract($data);
        require_once APP_PATH . 'views/' . $view . '.php';
    }
}
