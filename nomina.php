<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/Nomina.php';
require_once __DIR__ . '/models/Employee.php';

$db = (new Database())->getConnection();
$nomina = new Nomina($db);
$employee = new Employee($db);
$stmt = $nomina->readAll();
$nominas = $stmt->fetchAll(PDO::FETCH_ASSOC);
$employees = $employee->read()->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es" data-bs-theme="auto">
<head>
<meta charset="UTF-8">
<title>Nómina</title>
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
            <a href="attendances.php" class="nav-link text-white"> Asistencias</a>
        </li>
        <li class="nav-item">
            <a href="nomina.php" class="nav-link active bg-primary text-white rounded">
                 Nómina
            </a>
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

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">Gestión de Nómina</h3>
        <button class="btn btn-success shadow-sm" onclick="openNominaModal()">
            <i class="fas fa-money-bill-wave me-2"></i> Agregar salario
        </button>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body table-responsive">

            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Empleado</th>
                        <th>Base</th>
                        <th>Bonificaciones</th>
                        <th>Deducciones</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($nominas as $n): ?>
                    <tr>
                        <td><?= $n['id'] ?></td>
                        <td><?= htmlspecialchars($n['employee_name'] ?: $n['id_empleado']) ?></td>
                        <td>$<?= number_format($n['salario_base']) ?></td>
                        <td>$<?= number_format($n['bonificaciones']) ?></td>
                        <td>$<?= number_format($n['deducciones']) ?></td>
                        <td class="fw-bold text-success">
                            $<?= number_format($n['salario_total']) ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        </div>
    </div>

</div>
</div>

    <div class="modal fade" id="nominaModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="nominaForm">
                    <div class="modal-header">
                        <h5 class="modal-title">Agregar salario</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" id="nominaId">

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Empleado</label>
                            <select name="employee_id" id="nominaEmployee" class="form-select" required>
                                <option value="">Seleccionar empleado</option>
                                <?php foreach ($employees as $emp): ?>
                                    <option value="<?= $emp['id'] ?>"><?= htmlspecialchars($emp['full_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Salario base</label>
                            <input type="number" step="0.01" name="salary_base" id="nominaBase" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Bonificaciones</label>
                            <input type="number" step="0.01" name="bonuses" id="nominaBonuses" class="form-control" value="0">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Deducciones</label>
                            <input type="number" step="0.01" name="deductions" id="nominaDeductions" class="form-control" value="0">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success">Guardar salario</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

        const nominaModalElement = document.getElementById('nominaModal');
        const nominaModal = new bootstrap.Modal(nominaModalElement);
        const nominaForm = document.getElementById('nominaForm');

        function openNominaModal() {
            nominaForm.reset();
            document.getElementById('nominaId').value = '';
            nominaModal.show();
        }

        if (nominaForm) {
            nominaForm.addEventListener('submit', async function(event) {
                event.preventDefault();
                const formData = new FormData(nominaForm);

                try {
                    const response = await fetch('controllers/NominaController.php?action=save', {
                        method: 'POST',
                        body: formData
                    });
                    const result = await response.json();
                    if (result.status === 'success') {
                        Swal.fire('¡Éxito!', 'Salario registrado correctamente.', 'success')
                            .then(() => location.reload());
                    } else {
                        Swal.fire('Error', result.message || 'No se pudo guardar el salario.', 'error');
                    }
                } catch (error) {
                    Swal.fire('Error', 'No se pudo conectar con el servidor.', 'error');
                }
            });
        }
</script>
</body>
</html>