<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Acceso denegado']);
    exit();
}

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Attendance.php';

$action = $_GET['action'] ?? '';

try {
    $database = new Database();
    $db = $database->getConnection();
    $attendance = new Attendance($db);

    if ($action === 'list') {
        $stmt = $attendance->readAll();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['status' => 'success', 'data' => $rows]);
        exit();
    }

    if ($action === 'save') {
        $attendance->employee_id = $_POST['employee_id'] ?? null;
        $attendance->date = $_POST['date'] ?? date('Y-m-d');
        $attendance->time_in = $_POST['time_in'] ?? null;
        $attendance->time_out = $_POST['time_out'] ?? null;
        $attendance->id = $_POST['id'] ?? null;

        if (empty($attendance->id)) {
            $success = $attendance->create();
        } else {
            $success = $attendance->update();
        }

        echo json_encode(['status' => $success ? 'success' : 'error']);
        exit();
    }

    if ($action === 'delete') {
        $attendance->id = $_GET['id'] ?? null;
        if (!empty($attendance->id)) {
            $success = $attendance->delete();
            echo json_encode(['status' => $success ? 'success' : 'error']);
            exit();
        }
    }

    if ($action === 'show') {
        $attendance->id = $_GET['id'] ?? null;
        $record = $attendance->readOne();
        echo json_encode(['status' => $record ? 'success' : 'error', 'data' => $record]);
        exit();
    }

    echo json_encode(['status' => 'error', 'message' => 'Acción no válida']);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
