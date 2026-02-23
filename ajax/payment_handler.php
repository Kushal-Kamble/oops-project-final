<?php
// ============================================
// ajax/payment_handler.php
// Payment AJAX requests yahan aati hain
// POLYMORPHISM demo - same call, alag class
// ============================================

header('Content-Type: application/json');

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/Payment.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {

    case 'process':
        $method    = $_POST['method']     ?? '';
        $studentId = intval($_POST['student_id'] ?? 0);
        $amount    = floatval($_POST['amount']   ?? 0);

        if (!$method || !$studentId || $amount <= 0) {
            echo json_encode(['success' => false, 'message' => 'Sab fields bhari zaroori hain!']);
            break;
        }

        try {
            // POLYMORPHISM yahan:
            // PaymentFactory decide karta hai kaunsi class banani hai
            // Par processPayment() call same tarike se hota hai
            $payment = PaymentFactory::make($method, $conn);
            $result  = $payment->processPayment($studentId, $amount);
            echo json_encode($result);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        break;

    case 'get_all':
        try {
            $payment  = new UPIPayment($conn); // koi bhi class chalegi, getAllPayments() BaseModel se hai
            $payments = $payment->getAllPayments();
            echo json_encode(['success' => true, 'data' => $payments]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action!']);
}