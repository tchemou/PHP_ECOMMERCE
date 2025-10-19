<?php
class DashboardController {
    private $transactionModel;
    private $productModel;

    public function __construct() {
        if (!isAdmin()) {
            redirect('auth/login');
            exit;
        }

        $this->transactionModel = new Transaction();
        $this->productModel = new Product();
    }

    public function index() {
        $dateFrom = $_GET['date_from'] ?? date('Y-m-01');
        $dateTo = $_GET['date_to'] ?? date('Y-m-d');

        $stats = $this->transactionModel->getStats($dateFrom, $dateTo);
        $channelStats = $this->transactionModel->getByChannel($dateFrom, $dateTo);
        $dateStats = $this->transactionModel->getByDate(30);
        $topProducts = $this->productModel->getTopSelling(10);

        $data = [
            'title' => 'Tableau de Bord',
            'stats' => $stats,
            'channel_stats' => $channelStats,
            'date_stats' => $dateStats,
            'top_products' => $topProducts,
            'date_from' => $dateFrom,
            'date_to' => $dateTo
        ];

        $this->view('admin/dashboard/index', $data);
    }

    private function view($view, $data = []) {
        extract($data);
        require_once APP_PATH . 'views/' . $view . '.php';
    }
}
