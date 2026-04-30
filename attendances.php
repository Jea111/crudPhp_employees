<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/Attendance.php';

$db = (new Database())->getConnection();
$attendance = new Attendance($db);
$stmt = $attendance->readAll();
$attendances = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es" data-bs-theme="auto">
<head>
<meta charset="UTF-8">
<title>Asistencias</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { overflow-x: hidden; }

.sidebar {
    width: 250px;
    height: 100vh;
    position: fixed;
}

.content {
    margin-left: 250px;
}

@media (max-width: 768px) {
    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
    }
    .content {
        margin-left: 0;
    }
}
</style>
</head>

<body class="bg-body-tertiary">

<div class="sidebar bg-dark text-white p-3">
    <h4 class="mb-4">Panel</h4>

    <ul class="nav flex-column">
        <li class="nav-item">
            <a href="index.php" class="nav-link text-white"> Empleados</a>
        </li>
        <li class="nav-item">
            <a href="admins.php" class="nav-link text-white"> Administradores</a>
        </li>
        <li class="nav-item">
            <a href="attendances.php" class="nav-link active bg-primary text-white rounded">
                 Asistencias
            </a>
        </li>
        <li class="nav-item">
            <a href="nomina.php" class="nav-link text-white"> Nómina</a>
        </li>

        <button class="btn btn-outline-light w-100" onclick="toggleTheme()">
            🌙 Modo oscuro
        </button>
        <hr>
            <a class="nav-link text-danger mt-5" href="controllers/AuthController.php?action=logout">
            <i class="fas fa-sign-out-alt me-2"></i> Cerrar Sesión
        </a>
    </ul>
</div>

<div class="content">
<div class="container py-4">

    <h3 class="fw-bold mb-4">Registro de Asistencias</h3>

    <div class="card shadow-sm border-0">
        <div class="card-body table-responsive">

            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Empleado</th>
                        <th>Fecha</th>
                        <th>Entrada</th>
                        <th>Salida</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($attendances as $a): ?>
                    <tr>
                        <td><?= $a['id'] ?></td>
                        <td><?= htmlspecialchars($a['employee_name'] ?: $a['id_empleado']) ?></td>
                        <td><?= $a['fecha'] ?></td>
                        <td><?= $a['hora_entrada'] ?></td>
                        <td><?= $a['hora_salida'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        </div>
    </div>

</div>
</div>
<script>
     function setTheme(theme) {
            document.documentElement.setAttribute('data-bs-theme', theme);
            localStorage.setItem('theme', theme);
        }

        function toggleTheme() {
            let current = localStorage.getItem('theme') || 'auto';
            let newTheme = current === 'dark' ? 'light' : 'dark';
            setTheme(newTheme);
        }

        (function () {
            let saved = localStorage.getItem('theme');
            if (saved) {
                setTheme(saved);
            } else {
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                setTheme(prefersDark ? 'dark' : 'light');
            }
        })();
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>