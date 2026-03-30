<?php
// classes/Plan.php
class Plan {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAllPlans() {
        $stmt = $this->pdo->query("SELECT * FROM membership_plans ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function getActivePlans() {
        $stmt = $this->pdo->query("SELECT * FROM membership_plans WHERE status = 'active' ORDER BY price ASC");
        return $stmt->fetchAll();
    }

    public function getPlanById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM membership_plans WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function addPlan($data) {
        $stmt = $this->pdo->prepare("INSERT INTO membership_plans (name, duration_months, price, description, features, status) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['name'],
            $data['duration_months'],
            $data['price'],
            $data['description'],
            $data['features'],
            $data['status'] ?? 'active'
        ]);
    }
}
?>
