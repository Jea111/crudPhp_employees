<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/User.php';

$db = (new Database())->getConnection();
$user = new User($db);

$editData = null;

// crear o actualizar 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $user->username = $_POST['username'];
    $user->password = $_POST['password'];

    if (!empty($_POST['id'])) {
        $user->update($_POST['id']);
        header("Location: admins.php?success=updated");
    } else {
        $user->create();
        header("Location: admins.php?success=created");
    }
    exit();
}

// eliminar 
if (isset($_GET['delete'])) {
    $user->delete($_GET['delete']);
    header("Location: admins.php?success=deleted");
    exit();
}

// editar 
if (isset($_GET['edit'])) {
    $editData = $user->getById($_GET['edit']);
}
// capturar busqueda
$searchUser = $_GET['search'] ?? '';

// decidir consulta
if (!empty($searchUser)) {
    $stmt = $user->searchUser($searchUser);
} else {
    $stmt = $user->getAll();
}

//  convertir a array
$admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es" data-bs-theme="auto">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css">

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
            <!-- <a href="index.php" class="nav-link text-white">📊 Dashboard</a> -->
            <a class="nav-link active" href="index.php"><i class="bi bi-people me-2"></i> Empleados</a>

        </li>
        <li class="nav-item">
            <a href="admins.php" class="nav-link active text-white">
                <i class="bi bi-person-badge me-2"></i> Administradores
            </a>
        </li>

        <li class="nav-item">
            <a href="attendances.php" class="nav-link text-white">
                <i class="bi bi-clock-history me-2"></i> Asistencias
            </a>
        </li>

        <li class="nav-item">
            <a href="nomina.php" class="nav-link text-white">
                <i class="bi bi-cash-stack me-2"></i> Nóminas
            </a>
        </li>
    </ul>

    <hr>

    <button class="btn btn-outline-light w-100" onclick="toggleTheme()">
        🌙 Modo oscuro
    </button>
    <hr>
    <a class="nav-link text-danger mt-5" href="controllers/AuthController.php?action=logout">
        <i class="fas fa-sign-out-alt me-2"></i> Cerrar Sesión
    </a>
</div>

<div class="content">
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">Administradores</h3>

        <button class="btn btn-primary rounded-pill"
                data-bs-toggle="modal"
                data-bs-target="#adminModal">
            + Nuevo Admin
        </button>

                    <!-- buscador por username -->
        <form method="GET" class="mb-3 d-flex">
            <input 
            type="text" 
            name="search" 
            class="form-control me-2" 
            placeholder="Buscar por nombre..."
            value="<?= htmlspecialchars($searchUser) ?>"
        >
            <button type="submit" class="btn btn-outline-primary">
                <i class="fas fa-search"></i>
            </button>
            <a href="admins.php" class="btn btn-outline-secondary ms-2">Limpiar</a>
        </form> 
    </div>

   


    <?php if(isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php if($_GET['success'] == 'created'): ?>
                Admin creado correctamente
            <?php elseif($_GET['success'] == 'updated'): ?>
                Admin actualizado correctamente
            <?php elseif($_GET['success'] == 'deleted'): ?>
                Admin eliminado correctamente
            <?php endif; ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-body table-responsive">
            <table class="table align-middle table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Contraseña</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($admins as $a): ?>
                    <tr>
                        <td><?= $a['id'] ?></td>
                        <td><?= $a['username'] ?></td>
                        <td>••••••</td>
                        <td class="text-end">
                            <a href="admins.php?edit=<?= $a['id'] ?>"
                               class="btn btn-warning btn-sm rounded-pill">
                                    <i class="fas fa-edit"></i>

                               
                                
                            </a>

                            <a href="admins.php?delete=<?= $a['id'] ?>"
                               class="btn btn-danger btn-sm rounded-pill"
                               onclick="return confirm('¿Eliminar admin?')">
                                    <i class="fas fa-trash"></i>
                               
                                
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
</div>

<div class="modal fade" id="adminModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">
            <?= $editData ? 'Editar Admin' : 'Nuevo Admin' ?>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <form method="POST">
        <div class="modal-body">

            <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">

            <div class="mb-3">
                <label class="form-label">Usuario</label>
                <input type="text" name="username"
                       class="form-control"
                       value="<?= $editData['username'] ?? '' ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Contraseña</label>
                <input type="text" name="password"
                       class="form-control"
                       value="<?= $editData['password'] ?? '' ?>" required>
            </div>

        </div>

        <div class="modal-footer">
            <button type="button" class="btn btn-secondary"
                    data-bs-dismiss="modal">Cancelar</button>

            <button class="btn btn-primary">
                <?= $editData ? 'Actualizar' : 'Guardar' ?>
            </button>
        </div>
      </form>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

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

<?php if($editData): ?>
<script>
    const modal = new bootstrap.Modal(document.getElementById('adminModal'));
    modal.show();
</script>
<?php endif; ?>

</body>
</html>