<?php
/**
 * index.php: Panel de control principal con lógica de guardado activa.
 */
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'config/Database.php';
require_once 'models/Employee.php';

$db = (new Database())->getConnection();
$employee = new Employee($db);
$search = $_GET['search'] ?? '';

if (!empty($search)) {
    $stmt = $employee->search($search);
} else {
    $stmt = $employee->read();
}
$employees = $employee->read()->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Gestión de Empleados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar { min-width: 250px; height: 100vh; background: #212529; color: white; position: sticky; top: 0; }
        .nav-link { color: #adb5bd; padding: 15px; transition: 0.3s; }
        .nav-link:hover { color: white; background: #343a40; }
        .nav-link.active { color: white; background: #0d6efd; }
    </style>
</head>
<body class="d-flex">

    <div class="sidebar shadow">
        <div class="p-4 text-center border-bottom border-secondary">
            <h5 class="fw-bold m-0 text-primary">RRHH SYSTEM</h5>
        </div>
        <nav class="nav flex-column mt-3">
            <a class="nav-link active" href="index.php"><i class="fas fa-users me-2"></i> Empleados</a>
            <!-- <a class="nav-link active" href="#"><i class="fas fa-users me-2"></i> Administradores</a> -->
            <a class="nav-link" href="admins.php">
            <i class="fas fa-user-shield me-2"></i> Administradores
            </a>

           
            
            <button class="btn btn-outline-light w-100" onclick="toggleTheme()">
                🌙 Modo oscuro
            </button>
            <hr>
             <a class="nav-link text-danger mt-5" href="controllers/AuthController.php?action=logout">
                <i class="fas fa-sign-out-alt me-2"></i> Cerrar Sesión
            </a>
        </nav>
    </div>

    <div class="container-fluid p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Bienvenido, <span class="text-primary"><?= htmlspecialchars($_SESSION['user_name']) ?></span></h4>
            <div class="btn-group">
                <button class="btn btn-primary shadow-sm" onclick="openModal()">
                    <i class="fas fa-plus me-2"></i> Nuevo Empleado
                </button>
                <button class="btn btn-success shadow-sm" onclick="openAttendanceModal()">
                    <i class="fas fa-calendar-plus me-2"></i> Nueva Asistencia
                </button>
            </div>
        </div>
       
        <!-- buscador por full_name -->
        <form method="GET" class="mb-3 d-flex">
            <input 
                type="text" 
                name="search" 
                class="form-control me-2" 
                placeholder="Buscar por nombre..."

                value="<?= htmlspecialchars($search) ?>"
                
            >
            <button type="submit" class="btn btn-outline-primary">
                <i class="fas fa-search"></i>
            </button>
            <a href="index.php" class="btn btn-outline-secondary ms-2">Limpiar</a>
        </form>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <table class="table table-hover m-0" id="employeeTable">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Nombre Completo</th>
                            <th>Puesto / Cargo</th>
                            <th>Email</th> <th>Fecha Ingreso</th> <th>Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr>
                            <td class="ps-4 fw-medium"><?= $row['full_name'] ?></td>
                            <td><?= $row['position'] ?></td>
                            <td><?= $row['email'] ?></td> <td><?= $row['hire_date'] ?></td> <td>
                                <span class="badge rounded-pill <?= $row['status'] ? 'bg-success' : 'bg-secondary' ?>">
                                    <?= $row['status'] ? 'Activo' : 'Inactivo' ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <button onclick="openModal(<?= $row['id'] ?>)" class="btn btn-sm btn-info text-white shadow-sm">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="deleteEmp(<?= $row['id'] ?>)" class="btn btn-sm btn-danger shadow-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="empModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="empForm">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitle">Nuevo Empleado</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" id="empId">
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold">NOMBRE COMPLETO</label>
                            <input type="text" name="full_name" id="empName" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">CORREO ELECTRÓNICO</label>
                            <input type="email" name="email" id="empEmail" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">PUESTO</label>
                            <input type="text" name="position" id="empPosition" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">FECHA DE CONTRATACIÓN</label>
                            <input type="date" name="hire_date" id="empHire" class="form-control" required>
                        </div>
                        <div class="mb-3 form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="status" id="empStatus" value="1" checked>
                            <label class="form-check-label">Empleado Activo</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="attendanceModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="attendanceForm">
                    <div class="modal-header">
                        <h5 class="modal-title">Nueva Asistencia</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" id="attendanceId">

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Empleado</label>
                            <select name="employee_id" id="attendanceEmployee" class="form-select" required>
                                <?php foreach ($employees as $emp): ?>
                                    <option value="<?= $emp['id'] ?>"><?= htmlspecialchars($emp['full_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Fecha</label>
                            <input type="date" name="date" id="attendanceDate" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Hora de Entrada</label>
                            <input type="time" name="time_in" id="attendanceTimeIn" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Hora de Salida</label>
                            <input type="time" name="time_out" id="attendanceTimeOut" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success">Guardar Asistencia</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        let myModal;
        let attendanceModal;
        let empForm;
        let attendanceForm;

        document.addEventListener('DOMContentLoaded', function() {
            const modalElement = document.getElementById('empModal');
            const attendanceElement = document.getElementById('attendanceModal');
            myModal = new bootstrap.Modal(modalElement);
            attendanceModal = new bootstrap.Modal(attendanceElement);
            empForm = document.getElementById('empForm');
            attendanceForm = document.getElementById('attendanceForm');
            
            if(empForm) {
                empForm.onsubmit = async (e) => {
                    e.preventDefault();
                    const formData = new FormData(empForm);
                    if(!formData.has('status')) formData.append('status', '0');

                    try {
                        const resp = await fetch('controllers/EmployeeController.php?action=save', {
                            method: 'POST',
                            body: formData
                        });
                        const res = await resp.json();
                        if(res.status === 'success') {
                            Swal.fire('¡Éxito!', 'Empleado guardado', 'success').then(() => location.reload());
                        } else {
                            Swal.fire('Error', res.message, 'error');
                        }
                    } catch (err) {
                        Swal.fire('Error', 'No se pudo procesar la solicitud', 'error');
                    }
                };
            }

            if (attendanceForm) {
                attendanceForm.onsubmit = async (e) => {
                    e.preventDefault();
                    const formData = new FormData(attendanceForm);

                    try {
                        const resp = await fetch('controllers/AttendanceController.php?action=save', {
                            method: 'POST',
                            body: formData
                        });
                        const res = await resp.json();
                        if (res.status === 'success') {
                            Swal.fire('¡Éxito!', 'Asistencia guardada', 'success').then(() => location.reload());
                        } else {
                            Swal.fire('Error', res.message, 'error');
                        }
                    } catch (err) {
                        Swal.fire('Error', 'No se pudo guardar la asistencia', 'error');
                    }
                };
            }
        });

        function openModal(id = null) {
            if (empForm) {
                empForm.reset();
                document.getElementById('empId').value = id || '';
                document.getElementById('modalTitle').innerText = id ? 'Editar Empleado' : 'Nuevo Empleado';

                if (id) {
                    const row = document.querySelector(`button[onclick="openModal(${id})"]`).closest('tr');
                    document.getElementById('empName').value = row.cells[0].innerText;
                    document.getElementById('empPosition').value = row.cells[1].innerText;
                    document.getElementById('empEmail').value = row.cells[2].innerText; // NUEVO
                    document.getElementById('empHire').value = row.cells[3].innerText;  // NUEVO
                }
                myModal.show();
            }
        }

        function openAttendanceModal() {
            if (attendanceForm) {
                attendanceForm.reset();
                document.getElementById('attendanceId').value = '';
                document.getElementById('attendanceDate').value = new Date().toISOString().slice(0, 10);
                attendanceModal.show();
            }
        }

        function deleteEmp(id) {
            Swal.fire({
                title: '¿Eliminar empleado?',
                text: "Esta acción borrará al empleado de la base de datos.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminar'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    const response = await fetch(`controllers/EmployeeController.php?action=delete&id=${id}`);
                    const res = await response.json();
                    if (res.status === 'success') {
                        Swal.fire('¡Borrado!', 'El registro ha sido eliminado.', 'success').then(() => location.reload());
                    }
                }
            });
        }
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
</body>
</html>