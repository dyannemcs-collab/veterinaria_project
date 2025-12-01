<<?php
// index.php
require './db/conexion.php'; 

// --- Lógica para obtener los próximos turnos (Read) ---
$proximos_turnos = [];
$error_turnos = null;

try {
    // Consulta para obtener los 5 turnos más próximos que están pendientes
    $sql = "
        SELECT 
            T.fecha_hora, T.motivo, T.estado, 
            M.nombre AS mascota, P.nombre AS propietario, 
            V.nombre AS veterinario
        FROM Turnos T
        JOIN Mascotas M ON T.id_mascota = M.id_mascota
        JOIN Propietarios P ON M.id_propietario = P.id_propietario
        JOIN Veterinarios V ON T.id_veterinario = V.id_veterinario
        WHERE T.estado = 'Pendiente' AND T.fecha_hora >= NOW()
        ORDER BY T.fecha_hora ASC
        LIMIT 5
    ";
    $stmt = $pdo->query($sql);
    $proximos_turnos = $stmt->fetchAll();
} catch (PDOException $e) {
    $error_turnos = "Error al cargar turnos: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | Clínica Veterinaria</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="./css/style.css"> 
</head>
<body>

    <nav class="navbar navbar-expand-lg header-custom sticky-top">
        <div class="container container-fluid">
            <a class="navbar-brand text-white fw-bold" href="./index.php">
                <img src="./imagenes/logo.jpg" alt="" height="40" class="me-2 rounded-circle">
                VETPLUS | Sistema de Gestión
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="views/registro_mascota.php">🐶 Registrar Mascota</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="views/listar_mascotas.php">📋 Ver Pacientes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="views/agendar_turno.php">📅 Agendar Turno</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <main class="container my-5">
        <div class="container-custom p-4">

            <?php 
            if (isset($_GET['status'])):
                $alert_class = ($_GET['status'] == 'success') ? 'alert-success' : 'alert-danger';
                $alert_icon = ($_GET['status'] == 'success') ? '✅' : '❌';
            ?>
                <div class="alert <?= $alert_class ?> alert-dismissible fade show" role="alert">
                    <?= $alert_icon . ' ' . htmlspecialchars($_GET['message']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <h2 class="mb-4 text-primary">Próximos Turnos Pendientes</h2>

            <?php if ($error_turnos): ?>
                <div class="alert alert-danger"><?= $error_turnos ?></div>
            <?php elseif (count($proximos_turnos) > 0): ?>
                
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead class="table-primary">
                            <tr>
                                <th>Fecha y Hora</th>
                                <th>Mascota</th>
                                <th>Propietario</th>
                                <th>Veterinario</th>
                                <th>Motivo</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($proximos_turnos as $turno): ?>
                                <tr>
                                    <td><?= date('d/m/Y H:i', strtotime($turno['fecha_hora'])) ?></td>
                                    <td><?= htmlspecialchars($turno['mascota']) ?></td>
                                    <td><?= htmlspecialchars($turno['propietario']) ?></td>
                                    <td><?= htmlspecialchars($turno['veterinario']) ?></td>
                                    <td><?= htmlspecialchars($turno['motivo']) ?></td>
                                    <td><span class="badge bg-warning text-dark"><?= htmlspecialchars($turno['estado']) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info" role="alert">
                    No hay turnos pendientes programados para el futuro.
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>