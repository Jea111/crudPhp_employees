<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Acceso denegado']);
    exit();
}

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Nomina.php';

$action = $_GET['action'] ?? '';

try {
    $database = new Database();
    $db = $database->getConnection();
    $nomina = new Nomina($db);

    if ($action === 'list') {
        $stmt = $nomina->readAll();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['status' => 'success', 'data' => $rows]);
        exit();
    }

    if ($action === 'save') {
        $nomina->employee_id = $_POST['employee_id'] ?? null;
        $nomina->salary_base = $_POST['salary_base'] ?? 0;
        $nomina->bonuses = $_POST['bonuses'] ?? 0;
        $nomina->deductions = $_POST['deductions'] ?? 0;
        $nomina->id = $_POST['id'] ?? null;

        if (empty($nomina->id)) {
            $success = $nomina->create();
        } else {
            $success = $nomina->update();
        }

        echo json_encode(['status' => $success ? 'success' : 'error']);
        exit();
    }

    if ($action === 'delete') {
        $nomina->id = $_GET['id'] ?? null;
        if (!empty($nomina->id)) {
            $success = $nomina->delete();
            echo json_encode(['status' => $success ? 'success' : 'error']);
            exit();
        }
    }

    if ($action === 'show') {
        $nomina->id = $_GET['id'] ?? null;
        $record = $nomina->readOne();
        echo json_encode(['status' => $record ? 'success' : 'error', 'data' => $record]);
        exit();
    }

    echo json_encode(['status' => 'error', 'message' => 'Acción no válida']);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
