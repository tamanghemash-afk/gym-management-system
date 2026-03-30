<?php
// classes/Staff.php
class Staff {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAllStaff() {
        $stmt = $this->pdo->query("SELECT s.*, u.name, u.email, u.phone, u.role, u.status FROM staff s JOIN users u ON s.user_id = u.id ORDER BY s.id DESC");
        return $stmt->fetchAll();
    }

    public function getTrainers() {
        $stmt = $this->pdo->query("SELECT u.id, u.name, u.email FROM users u WHERE u.role = 'trainer' AND u.status = 'active'");
        return $stmt->fetchAll();
    }

    public function addStaff($data) {
        try {
            $this->pdo->beginTransaction();

            $stmt = $this->pdo->prepare("INSERT INTO users (name, email, password, role, phone, photo, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $data['name'], 
                $data['email'], 
                password_hash($data['password'], PASSWORD_DEFAULT),
                $data['role'], // admin or trainer
                $data['phone'],
                $data['photo'] ?? null,
                $data['status'] ?? 'active'
            ]);
            $user_id = $this->pdo->lastInsertId();

            $stmt = $this->pdo->prepare("INSERT INTO staff (user_id, designation, salary, shift, specialization, hire_date) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $user_id,
                $data['designation'] ?? null,
                $data['salary'] ?? null,
                $data['shift'] ?? null,
                $data['specialization'] ?? null,
                $data['hire_date'] ?? date('Y-m-d')
            ]);

            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            error_log("Add Staff Error: " . $e->getMessage());
            return false;
        }
    }
}
?>
