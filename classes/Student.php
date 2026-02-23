<?php
// ============================================
// classes/Student.php
//
// OOPS CONCEPT 3 - INHERITANCE:
//   Student extends BaseModel
//   getAll(), getById(), delete(), count()
//   → ye sab FREE milte hain BaseModel se!
//   Student ko sirf apne kaam likhne hain.
// ============================================

require_once __DIR__ . '/BaseModel.php';

class Student extends BaseModel {

    // Ye $table BaseModel mein use hoga SQL mein
    protected $table = 'students';

    // -----------------------------------------------
    // Student create karo
    // -----------------------------------------------
    public function create(array $data): array {

        // Validation (private rakh sakte the, yahan simple rakh raha hoon)
        if (empty(trim($data['name'])))   return ['success' => false, 'message' => 'Naam zaroori hai!'];
        if (empty(trim($data['email'])))  return ['success' => false, 'message' => 'Email zaroori hai!'];
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) return ['success' => false, 'message' => 'Valid email daalo!'];
        if (empty(trim($data['course']))) return ['success' => false, 'message' => 'Course zaroori hai!'];

        // Duplicate email check
        $stmt = $this->getConn()->prepare("SELECT id FROM students WHERE email = ?");
        $stmt->bind_param("s", $data['email']);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            return ['success' => false, 'message' => 'Ye email already exist karta hai!'];
        }

        // Insert
        $name       = trim($data['name']);
        $email      = trim($data['email']);
        $course     = trim($data['course']);
        $grade      = $data['grade']      ?? 'C';
        $fees_paid  = floatval($data['fees_paid']  ?? 0);
        $total_fees = floatval($data['total_fees'] ?? 50000);

        $stmt = $this->getConn()->prepare(
            "INSERT INTO students (name, email, course, grade, fees_paid, total_fees)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("ssssdd", $name, $email, $course, $grade, $fees_paid, $total_fees);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => "✅ {$name} add ho gaya!", 'id' => $this->getConn()->insert_id];
        }

        return ['success' => false, 'message' => 'Add nahi hua, dobara try karo!'];
    }

    // -----------------------------------------------
    // Student update karo
    // -----------------------------------------------
    public function update(int $id, array $data): array {

        if (empty(trim($data['name'])))  return ['success' => false, 'message' => 'Naam zaroori hai!'];
        if (empty(trim($data['email']))) return ['success' => false, 'message' => 'Email zaroori hai!'];

        $name       = trim($data['name']);
        $email      = trim($data['email']);
        $course     = trim($data['course']);
        $grade      = $data['grade']      ?? 'C';
        $fees_paid  = floatval($data['fees_paid']  ?? 0);
        $total_fees = floatval($data['total_fees'] ?? 50000);

        $stmt = $this->getConn()->prepare(
            "UPDATE students SET name=?, email=?, course=?, grade=?, fees_paid=?, total_fees=?
             WHERE id=?"
        );
        $stmt->bind_param("ssssddí", $name, $email, $course, $grade, $fees_paid, $total_fees, $id);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => '✅ Update ho gaya!'];
        }

        return ['success' => false, 'message' => 'Update nahi hua!'];
    }

    // -----------------------------------------------
    // Dashboard ke liye stats
    // -----------------------------------------------
    public function getStats(): array {
        $conn = $this->getConn();

        $r = $conn->query("SELECT COUNT(*) as c FROM students");
        $total = (int) $r->fetch_assoc()['c'];

        $r = $conn->query("SELECT SUM(fees_paid) as s FROM students");
        $collected = floatval($r->fetch_assoc()['s'] ?? 0);

        $r = $conn->query("SELECT SUM(total_fees - fees_paid) as s FROM students");
        $pending = floatval($r->fetch_assoc()['s'] ?? 0);

        return [
            'total'     => $total,
            'collected' => $collected,
            'pending'   => $pending,
        ];
    }
}