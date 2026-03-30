<?php
// classes/Payment.php
class Payment {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAllPayments() {
        $stmt = $this->pdo->query("SELECT p.*, m.membership_no, u.name as member_name, pl.name as plan_name FROM payments p JOIN members m ON p.member_id = m.id JOIN users u ON m.user_id = u.id LEFT JOIN membership_plans pl ON p.plan_id = pl.id ORDER BY p.payment_date DESC, p.id DESC");
        return $stmt->fetchAll();
    }

    public function addPayment($data) {
        $stmt = $this->pdo->prepare("INSERT INTO payments (member_id, plan_id, amount, payment_date, payment_method, transaction_id, status, next_due_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['member_id'],
            $data['plan_id'],
            $data['amount'],
            $data['payment_date'],
            $data['payment_method'],
            $data['transaction_id'] ?? null,
            $data['status'] ?? 'paid',
            $data['next_due_date'] ?? null
        ]);
    }

    public function getRevenueThisMonth() {
        $start = date('Y-m-01');
        $end = date('Y-m-t');
        $stmt = $this->pdo->prepare("SELECT SUM(amount) FROM payments WHERE payment_date BETWEEN ? AND ? AND status = 'paid'");
        $stmt->execute([$start, $end]);
        return $stmt->fetchColumn() ?: 0;
    }
}
?>
