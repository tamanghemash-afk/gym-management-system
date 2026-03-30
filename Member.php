<?php
// classes/Member.php
class Member {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function generateMembershipNo() {
        $prefix = "MEM-";
        $stmt = $this->pdo->query("SELECT membership_no FROM members ORDER BY id DESC LIMIT 1");
        $last = $stmt->fetch();
        if ($last) {
            $lastNo = (int)str_replace($prefix, "", $last['membership_no']);
            return $prefix . str_pad($lastNo + 1, 4, "0", STR_PAD_LEFT);
        }
        return $prefix . "0001";
    }

    public function addMember($data) {
        try {
            $this->pdo->beginTransaction();

            $stmt = $this->pdo->prepare("INSERT INTO users (name, email, password, role, phone, photo, status) VALUES (?, ?, ?, 'member', ?, ?, ?)");
            $stmt->execute([
                $data['name'], 
                $data['email'], 
                password_hash($data['password'], PASSWORD_DEFAULT),
                $data['phone'],
                $data['photo'] ?? null,
                $data['status'] ?? 'active'
            ]);
            $user_id = $this->pdo->lastInsertId();

            $membership_no = $this->generateMembershipNo();

            $stmt = $this->pdo->prepare("INSERT INTO members (user_id, membership_no, dob, gender, address, emergency_contact, blood_group, plan_id, join_date, expiry_date, trainer_id, height, weight, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $user_id,
                $membership_no,
                $data['dob'] ?? null,
                $data['gender'] ?? null,
                $data['address'] ?? null,
                $data['emergency_contact'] ?? null,
                $data['blood_group'] ?? null,
                $data['plan_id'] ?? null,
                $data['join_date'],
                $data['expiry_date'],
                $data['trainer_id'] ?? null,
                $data['height'] ?? null,
                $data['weight'] ?? null,
                $data['status'] ?? 'pending'
            ]);

            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            error_log("Add Member Error: " . $e->getMessage());
            return false;
        }
    }

    public function updateMember($id, $data) {
        try {
            $this->pdo->beginTransaction();
            
            $stmt = $this->pdo->prepare("SELECT user_id FROM members WHERE id = ?");
            $stmt->execute([$id]);
            $user_id = $stmt->fetchColumn();

            $stmt = $this->pdo->prepare("UPDATE users SET name=?, email=?, phone=?, status=? WHERE id=?");
            $stmt->execute([$data['name'], $data['email'], $data['phone'], $data['status'], $user_id]);

            $stmt = $this->pdo->prepare("UPDATE members SET dob=?, gender=?, address=?, emergency_contact=?, blood_group=?, plan_id=?, expiry_date=?, trainer_id=?, height=?, weight=?, status=? WHERE id=?");
            $stmt->execute([
                $data['dob'] ?? null, 
                $data['gender'] ?? null, 
                $data['address'] ?? null, 
                $data['emergency_contact'] ?? null, 
                $data['blood_group'] ?? null,
                $data['plan_id'] ?? null, 
                $data['expiry_date'], 
                $data['trainer_id'] ?? null, 
                $data['height'] ?? null, 
                $data['weight'] ?? null, 
                $data['status'],
                $id
            ]);

            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            error_log("Update Member Error: " . $e->getMessage());
            return false;
        }
    }

    public function deleteMember($id) {
        try {
            $stmt = $this->pdo->prepare("SELECT user_id FROM members WHERE id = ?");
            $stmt->execute([$id]);
            $user_id = $stmt->fetchColumn();
            
            $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = ?");
            return $stmt->execute([$user_id]);
        } catch (Exception $e) {
            error_log("Delete Member Error: " . $e->getMessage());
            return false;
        }
    }

    public function getAllMembers() {
        $stmt = $this->pdo->query("SELECT m.*, u.name, u.email, u.phone, u.photo, p.name as plan_name FROM members m JOIN users u ON m.user_id = u.id LEFT JOIN membership_plans p ON m.plan_id = p.id ORDER BY m.id DESC");
        return $stmt->fetchAll();
    }

    public function getMemberById($id) {
        $stmt = $this->pdo->prepare("SELECT m.*, u.name, u.email, u.phone, u.photo, p.name as plan_name, p.price, p.duration_months FROM members m JOIN users u ON m.user_id = u.id LEFT JOIN membership_plans p ON m.plan_id = p.id WHERE m.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function countMembers() {
        return $this->pdo->query("SELECT COUNT(*) FROM members")->fetchColumn();
    }
}
?>
