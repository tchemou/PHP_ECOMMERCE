<?php
class TransactionController {
    private $transactionModel;

    public function __construct() {
        if (!isAdmin()) {
            redirect('auth/login');
            exit;
        }

        $this->transactionModel = new Transaction();
    }

    public function index() {
        $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
        $offset = ($page - 1) * ITEMS_PER_PAGE;

        $filters = [
            'limit' => ITEMS_PER_PAGE,
            'offset' => $offset
        ];

        if (!empty($_GET['status'])) {
            $filters['status'] = sanitize($_GET['status']);
        }

        if (!empty($_GET['channel'])) {
            $filters['channel'] = sanitize($_GET['channel']);
        }

        if (!empty($_GET['date_from'])) {
            $filters['date_from'] = sanitize($_GET['date_from']);
        }

        if (!empty($_GET['date_to'])) {
            $filters['date_to'] = sanitize($_GET['date_to']);
        }

        $transactions = $this->transactionModel->getAll($filters);
        $totalTransactions = $this->transactionModel->count($filters);
        $totalPages = ceil($totalTransactions / ITEMS_PER_PAGE);

        $data = [
            'title' => 'Gestion des Transactions',
            'transactions' => $transactions,
            'current_page' => $page,
            'total_pages' => $totalPages,
            'filters' => $filters
        ];

        $this->renderView('admin/transaction/index', $data);
    }

    public function view($id) {
        $transaction = $this->transactionModel->getById($id);

        if (!$transaction) {
            $_SESSION['error_message'] = 'Transaction introuvable';
            redirect('admin/transaction/index');
            return;
        }

        $items = $this->transactionModel->getItems($id);

        $data = [
            'title' => 'Détails Transaction #' . $id,
            'transaction' => $transaction,
            'items' => $items
        ];

        $this->renderView('admin/transaction/view', $data);
    }

    public function updateStatus($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('admin/transaction/index');
            return;
        }

        if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['error_message'] = 'Token CSRF invalide';
            redirect('admin/transaction/view/' . $id);
            return;
        }

        $status = sanitize($_POST['status'] ?? '');
        $finalizedAmount = !empty($_POST['finalized_amount']) ? floatval($_POST['finalized_amount']) : null;

        if ($this->transactionModel->updateStatus($id, $status, $finalizedAmount)) {
            $_SESSION['success_message'] = 'Statut mis à jour';
        } else {
            $_SESSION['error_message'] = 'Erreur lors de la mise à jour';
        }

        redirect('admin/transaction/view/' . $id);
    }

    public function export() {
        $filters = [];

        if (!empty($_GET['status'])) {
            $filters['status'] = sanitize($_GET['status']);
        }

        if (!empty($_GET['date_from'])) {
            $filters['date_from'] = sanitize($_GET['date_from']);
        }

        if (!empty($_GET['date_to'])) {
            $filters['date_to'] = sanitize($_GET['date_to']);
        }

        $transactions = $this->transactionModel->getAll($filters);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="transactions_' . date('Y-m-d') . '.csv"');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        fputcsv($output, ['ID', 'Date', 'Client', 'Email', 'Téléphone', 'Total', 'Canal', 'Statut']);

        foreach ($transactions as $transaction) {
            fputcsv($output, [
                $transaction['id'],
                $transaction['created_at'],
                $transaction['customer_name'],
                $transaction['customer_email'],
                $transaction['customer_phone'],
                $transaction['total_amount'],
                $transaction['channel'],
                $transaction['status']
            ]);
        }

        fclose($output);
        exit;
    }

    private function renderView($view, $data = []) {
        extract($data);
        require_once APP_PATH . 'views/' . $view . '.php';
    }
}
