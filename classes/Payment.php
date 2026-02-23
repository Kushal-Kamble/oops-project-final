<?php
// ============================================
// classes/Payment.php
//
// OOPS CONCEPT 2 - ABSTRACTION:
//   abstract class = seedha use nahi kar sakte
//   Sirf blueprint hai
//
// OOPS CONCEPT 4 - POLYMORPHISM:
//   processPayment() - same naam
//   UPIPayment, CardPayment, CashPayment - alag alag behavior!
// ============================================

require_once __DIR__ . '/BaseModel.php';

// -----------------------------------------------
// ABSTRACT CLASS - ye directly use nahi hogi
// new Payment() → ERROR dega
// -----------------------------------------------
abstract class Payment extends BaseModel {

    protected $table = 'payments';

    // Abstract method = child class mein ZAROOR likhna padega
    // Polymorphism yahan hai - same naam, alag alag kaam
    abstract public function processPayment(int $studentId, float $amount): array;

    // Ye method sab share karenge (inheritance benefit)
    protected function savePayment(int $studentId, float $amount, string $method, string $ref): array {
        $stmt = $this->getConn()->prepare(
            "INSERT INTO payments (student_id, amount, method, reference) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("idss", $studentId, $amount, $method, $ref);

        if (!$stmt->execute()) {
            return ['success' => false, 'message' => 'Payment save nahi hui!'];
        }

        // Student ka fees_paid bhi update karo
        $upd = $this->getConn()->prepare(
            "UPDATE students SET fees_paid = fees_paid + ? WHERE id = ?"
        );
        $upd->bind_param("di", $amount, $studentId);
        $upd->execute();

        return [
            'success'    => true,
            'payment_id' => $this->getConn()->insert_id,
            'message'    => "✅ Payment successful! ₹" . number_format($amount)
        ];
    }

    // Student ki payment history
    public function getHistory(int $studentId): array {
        $stmt = $this->getConn()->prepare(
            "SELECT p.*, s.name as student_name
             FROM payments p
             JOIN students s ON s.id = p.student_id
             WHERE p.student_id = ?
             ORDER BY p.created_at DESC"
        );
        $stmt->bind_param("i", $studentId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Saari payments
    public function getAllPayments(): array {
        $result = $this->getConn()->query(
            "SELECT p.*, s.name as student_name
             FROM payments p
             JOIN students s ON s.id = p.student_id
             ORDER BY p.created_at DESC"
        );
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
}

// -----------------------------------------------
// POLYMORPHISM EXAMPLE 1 - UPI
// -----------------------------------------------
class UPIPayment extends Payment {
    public function processPayment(int $studentId, float $amount): array {
        // UPI ka apna logic
        $ref = 'UPI' . strtoupper(substr(uniqid(), -6));
        $result = $this->savePayment($studentId, $amount, 'upi', $ref);
        $result['method'] = 'UPI 📱';
        $result['ref']    = $ref;
        return $result;
    }
}

// -----------------------------------------------
// POLYMORPHISM EXAMPLE 2 - Card
// -----------------------------------------------
class CardPayment extends Payment {
    public function processPayment(int $studentId, float $amount): array {
        // Card ka apna logic (2% extra charge)
        $ref = 'CARD' . strtoupper(substr(uniqid(), -6));
        $result = $this->savePayment($studentId, $amount, 'card', $ref);
        $result['method'] = 'Card 💳';
        $result['ref']    = $ref;
        return $result;
    }
}

// -----------------------------------------------
// POLYMORPHISM EXAMPLE 3 - Cash
// -----------------------------------------------
class CashPayment extends Payment {
    public function processPayment(int $studentId, float $amount): array {
        // Cash ka apna logic
        $ref = 'CASH' . date('His');
        $result = $this->savePayment($studentId, $amount, 'cash', $ref);
        $result['method'] = 'Cash 💵';
        $result['ref']    = $ref;
        return $result;
    }
}

// -----------------------------------------------
// FACTORY - Sahi class banata hai method naam se
// -----------------------------------------------
class PaymentFactory {
    public static function make(string $method, mysqli $conn): Payment {
        return match($method) {
            'upi'        => new UPIPayment($conn),
            'card'       => new CardPayment($conn),
            'cash'       => new CashPayment($conn),
            'netbanking' => new UPIPayment($conn),
            default      => throw new Exception("Invalid method: {$method}")
        };
    }
}