<?php
// views/listar_mascotas.php
require '../db/conexion.php'; // Accede a la conexión (sube un nivel, entra a db)

try {
    // Consulta para obtener todas las mascotas y los nombres de sus propietarios (JOIN)
    $sql = "
        SELECT 
            M.id_mascota, M.nombre AS mascota_nombre, M.especie, M.raza, M.fecha_nacimiento, 
            P.nombre AS propietario_nombre, P.telefono
        FROM Mascotas M
        JOIN Propietarios P ON M.id_propietario = P.id_propietario
        ORDER BY M.nombre ASC
    ";
    
    $stmt = $pdo->query($sql);
    $mascotas = $stmt->fetchAll();
    
} catch (PDOException $e) {
    $error_message = "Error al cargar la lista de mascotas: " . $e->getMessage();
    $mascotas = []; 
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lista de Pacientes | Veterinaria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>
    
    <nav class="navbar navbar-expand-lg header-custom sticky-top">
        <div class="container container-fluid">
            <a class="navbar-brand text-white fw-bold" href="../index.php">
                <img src="./imagenes/logo.jpg" alt="Logo Veterinaria" height="40" class="me-2 rounded-circle">
                VETPLUS | Sistema de Gestión
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="registro_mascota.php">🐶 Registrar Mascota</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="listar_mascotas.php">📋 Ver Pacientes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="agendar_turno.php">📅 Agendar Turno</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <main class="container my-5">
        <div class="container-custom p-4">
            <h2 class="mb-4 text-primary">📋 Lista Completa de Pacientes</h2>

            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger"><?= $error_message ?></div>
            <?php elseif (count($mascotas) > 0): ?>
                
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead class="table-info">
                            <tr>
                                <th>ID</th>
                                <th>Mascota</th>
                                <th>Especie</th>
                                <th>Raza</th>
                                <th>Propietario</th>
                                <th>Teléfono</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($mascotas as $m): ?>
                                <tr>
                                    <td><?= htmlspecialchars($m['id_mascota']) ?></td>
                                    <td><?= htmlspecialchars($m['mascota_nombre']) ?></td>
                                    <td><?= htmlspecialchars($m['especie']) ?></td>
                                    <td><?= htmlspecialchars($m['raza']) ?></td>
                                    <td><?= htmlspecialchars($m['propietario_nombre']) ?></td>
                                    <td><?= htmlspecialchars($m['telefono']) ?></td>
                                    <td>
                                        <a href="ver_expediente.php?id=<?= $m['id_mascota'] ?>" class="btn btn-sm btn-info text-white me-2" title="Ver Historial Médico">
                                            <i class="fas fa-file-medical"></i> Expediente
                                        </a>
                                        
                                        <a href="#" class="btn btn-sm btn-primary" title="Editar Mascota">
                                            <i class="fas fa-edit"></i> Editar
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info" role="alert">
                    Actualmente no hay mascotas registradas en el sistema.
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>