<?php
// ============================================
// ajax/student_handler.php
// jQuery yahan AJAX call karta hai
// Ye file action check karti hai aur response deti hai
// ============================================

header('Content-Type: application/json');

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/Student.php';

$action  = $_POST['action'] ?? $_GET['action'] ?? '';
$student = new Student($conn);

switch ($action) {

    case 'get_all':
        echo json_encode(['success' => true, 'data' => $student->getAll()]);
        break;

    case 'get_stats':
        echo json_encode(['success' => true, 'data' => $student->getStats()]);
        break;

    case 'get_one':
        $id   = intval($_GET['id'] ?? 0);
        $data = $student->getById($id);
        if ($data) {
            echo json_encode(['success' => true, 'data' => $data]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Student nahi mila!']);
        }
        break;

    case 'create':
        $result = $student->create([
            'name'       => trim($_POST['name']       ?? ''),
            'email'      => trim($_POST['email']      ?? ''),
            'course'     => trim($_POST['course']     ?? ''),
            'grade'      => trim($_POST['grade']      ?? 'C'),
            'fees_paid'  => $_POST['fees_paid']       ?? 0,
            'total_fees' => $_POST['total_fees']      ?? 50000,
        ]);
        echo json_encode($result);
        break;

    case 'update':
        $id     = intval($_POST['id'] ?? 0);
        $result = $student->update($id, [
            'name'       => trim($_POST['name']       ?? ''),
            'email'      => trim($_POST['email']      ?? ''),
            'course'     => trim($_POST['course']     ?? ''),
            'grade'      => trim($_POST['grade']      ?? 'C'),
            'fees_paid'  => $_POST['fees_paid']       ?? 0,
            'total_fees' => $_POST['total_fees']      ?? 50000,
        ]);
        echo json_encode($result);
        break;

    case 'delete':
        $id = intval($_POST['id'] ?? 0);
        if ($student->delete($id)) {
            echo json_encode(['success' => true, 'message' => '🗑️ Student delete ho gaya!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Delete nahi hua!']);
        }
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action: ' . $action]);
}