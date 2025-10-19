<?php
class Transaction {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create($data, $items) {
        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("INSERT INTO transactions
                                        (user_id, customer_name, customer_email, customer_phone, total_amount, channel, status, notes)
                                        VALUES (:user_id, :customer_name, :customer_email, :customer_phone, :total_amount, :channel, :status, :notes)");

            $stmt->execute([
                ':user_id' => $data['user_id'] ?? null,
                ':customer_name' => $data['customer_name'],
                ':customer_email' => $data['customer_email'] ?? null,
                ':customer_phone' => $data['customer_phone'] ?? null,
                ':total_amount' => $data['total_amount'],
                ':channel' => $data['channel'],
                ':status' => 'pending',
                ':notes' => $data['notes'] ?? null
            ]);

            $transactionId = $this->db->lastInsertId();

            $itemStmt = $this->db->prepare("INSERT INTO transaction_items
                                            (transaction_id, product_id, product_name, price, quantity, subtotal)
                                            VALUES (:transaction_id, :product_id, :product_name, :price, :quantity, :subtotal)");

            foreach ($items as $item) {
                $itemStmt->execute([
                    ':transaction_id' => $transactionId,
                    ':product_id' => $item['id'],
                    ':product_name' => $item['name'],
                    ':price' => $item['price'],
                    ':quantity' => $item['quantity'],
                    ':subtotal' => $item['price'] * $item['quantity']
                ]);
            }

            $this->db->commit();
            return $transactionId;

        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function getAll($filters = []) {
        $sql = "SELECT t.*, u.name as user_name, u.email as user_email
                FROM transactions t
                LEFT JOIN users u ON t.user_id = u.id
                WHERE 1=1";
        $params = [];

        if (!empty($filters['status'])) {
            $sql .= " AND t.status = :status";
            $params[':status'] = $filters['status'];
        }

        if (!empty($filters['channel'])) {
            $sql .= " AND t.channel = :channel";
            $params[':channel'] = $filters['channel'];
        }

        if (!empty($filters['date_from'])) {
            $sql .= " AND DATE(t.created_at) >= :date_from";
            $params[':date_from'] = $filters['date_from'];
        }

        if (!empty($filters['date_to'])) {
            $sql .= " AND DATE(t.created_at) <= :date_to";
            $params[':date_to'] = $filters['date_to'];
        }

        $sql .= " ORDER BY t.created_at DESC";

        if (!empty($filters['limit'])) {
            $offset = !empty($filters['offset']) ? $filters['offset'] : 0;
            $sql .= " LIMIT :offset, :limit";
            $params[':offset'] = (int)$offset;
            $params[':limit'] = (int)$filters['limit'];
        }

        $stmt = $this->db->prepare($sql);

        foreach ($params as $key => $value) {
            if ($key === ':offset' || $key === ':limit') {
                $stmt->bindValue($key, $value, PDO::PARAM_INT);
            } else {
                $stmt->bindValue($key, $value);
            }
        }

        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT t.*, u.name as user_name, u.email as user_email
                                     FROM transactions t
                                     LEFT JOIN users u ON t.user_id = u.id
                                     WHERE t.id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function getItems($transactionId) {
        $stmt = $this->db->prepare("SELECT ti.*, p.image as product_image
                                     FROM transaction_items ti
                                     LEFT JOIN products p ON ti.product_id = p.id
                                     WHERE ti.transaction_id = :transaction_id");
        $stmt->execute([':transaction_id' => $transactionId]);
        return $stmt->fetchAll();
    }

    public function updateStatus($id, $status, $finalizedAmount = null) {
        $sql = "UPDATE transactions SET status = :status";
        $params = [':id' => $id, ':status' => $status];

        if ($status === 'finalized' && $finalizedAmount !== null) {
            $sql .= ", finalized_amount = :finalized_amount, finalized_at = NOW()";
            $params[':finalized_amount'] = $finalizedAmount;
        }

        $sql .= " WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function getStats($dateFrom = null, $dateTo = null) {
        $params = [];
        $dateFilter = "";

        if ($dateFrom && $dateTo) {
            $dateFilter = " AND DATE(created_at) BETWEEN :date_from AND :date_to";
            $params[':date_from'] = $dateFrom;
            $params[':date_to'] = $dateTo;
        }

        $stats = [];

        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM transactions WHERE 1=1" . $dateFilter);
        $stmt->execute($params);
        $stats['total_transactions'] = $stmt->fetch()['total'];

        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM transactions WHERE status = 'finalized'" . $dateFilter);
        $stmt->execute($params);
        $stats['finalized_transactions'] = $stmt->fetch()['total'];

        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM transactions WHERE status = 'pending'" . $dateFilter);
        $stmt->execute($params);
        $stats['pending_transactions'] = $stmt->fetch()['total'];

        $stats['conversion_rate'] = $stats['total_transactions'] > 0
            ? ($stats['finalized_transactions'] / $stats['total_transactions']) * 100
            : 0;

        $stmt = $this->db->prepare("SELECT SUM(total_amount) as total FROM transactions WHERE 1=1" . $dateFilter);
        $stmt->execute($params);
        $stats['estimated_revenue'] = $stmt->fetch()['total'] ?? 0;

        $stmt = $this->db->prepare("SELECT SUM(finalized_amount) as total FROM transactions WHERE status = 'finalized'" . $dateFilter);
        $stmt->execute($params);
        $stats['actual_revenue'] = $stmt->fetch()['total'] ?? 0;

        return $stats;
    }

    public function getByChannel($dateFrom = null, $dateTo = null) {
        $params = [];
        $dateFilter = "";

        if ($dateFrom && $dateTo) {
            $dateFilter = " AND DATE(created_at) BETWEEN :date_from AND :date_to";
            $params[':date_from'] = $dateFrom;
            $params[':date_to'] = $dateTo;
        }

        $stmt = $this->db->prepare("SELECT channel,
                                     COUNT(*) as count,
                                     SUM(CASE WHEN status = 'finalized' THEN 1 ELSE 0 END) as finalized_count,
                                     SUM(total_amount) as total_amount,
                                     SUM(finalized_amount) as finalized_amount
                                     FROM transactions
                                     WHERE 1=1" . $dateFilter . "
                                     GROUP BY channel
                                     ORDER BY count DESC");
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getByDate($days = 30) {
        $stmt = $this->db->prepare("SELECT DATE(created_at) as date,
                                     COUNT(*) as count,
                                     SUM(CASE WHEN status = 'finalized' THEN 1 ELSE 0 END) as finalized_count,
                                     SUM(total_amount) as total_amount,
                                     SUM(finalized_amount) as finalized_amount
                                     FROM transactions
                                     WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL :days DAY)
                                     GROUP BY DATE(created_at)
                                     ORDER BY date ASC");
        $stmt->bindValue(':days', $days, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function count($filters = []) {
        $sql = "SELECT COUNT(*) as total FROM transactions WHERE 1=1";
        $params = [];

        if (!empty($filters['status'])) {
            $sql .= " AND status = :status";
            $params[':status'] = $filters['status'];
        }

        if (!empty($filters['channel'])) {
            $sql .= " AND channel = :channel";
            $params[':channel'] = $filters['channel'];
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        return $result['total'];
    }
}
