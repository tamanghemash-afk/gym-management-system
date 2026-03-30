<?php
// classes/Attendance.php
class Attendance {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function markCheckIn($member_id, $marked_by = null) {
        $date = date('Y-m-d');
        $time = date('Y-m-d H:i:s');
        
        $stmt = $this->pdo->prepare("SELECT id, check_out FROM attendance WHERE member_id = ? AND date = ? ORDER BY id DESC LIMIT 1");
        $stmt->execute([$member_id, $date]);
        $last_record = $stmt->fetch();

        if ($last_record && !$last_record['check_out']) {
            return ['status' => 'error', 'message' => 'User already checked in and has not checked out.'];
        }

        $stmt = $this->pdo->prepare("INSERT INTO attendance (member_id, check_in, date, marked_by) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$member_id, $time, $date, $marked_by])) {
            return ['status' => 'success', 'message' => 'Checked in successfully.'];
        }
        return ['status' => 'error', 'message' => 'Failed to check in.'];
    }

    public function markCheckOut($member_id) {
        $date = date('Y-m-d');
        $time = date('Y-m-d H:i:s');
        
        $stmt = $this->pdo->prepare("SELECT id, check_in FROM attendance WHERE member_id = ? AND date = ? AND check_out IS NULL ORDER BY id DESC LIMIT 1");
        $stmt->execute([$member_id, $date]);
        $record = $stmt->fetch();

        if ($record) {
            $duration = round((strtotime($time) - strtotime($record['check_in'])) / 60);
            $stmt = $this->pdo->prepare("UPDATE attendance SET check_out = ?, duration_minutes = ? WHERE id = ?");
            if ($stmt->execute([$time, $duration, $record['id']])) {
                return ['status' => 'success', 'message' => 'Checked out successfully.'];
            }
        }
        return ['status' => 'error', 'message' => 'No active check-in found.'];
    }

    public function getTodayAttendance() {
        $date = date('Y-m-d');
        $stmt = $this->pdo->prepare("SELECT a.*, u.name as member_name, m.membership_no FROM attendance a JOIN members m ON a.member_id = m.id JOIN users u ON m.user_id = u.id WHERE a.date = ? ORDER BY a.check_in DESC");
        $stmt->execute([$date]);
        return $stmt->fetchAll();
    }
}
?>
