<?php
// views/agendar_turno.php
require '../db/conexion.php'; 

// Lógica para obtener las mascotas registradas
try {
    $sql_mascotas = "SELECT id_mascota, nombre FROM Mascotas ORDER BY nombre ASC";
    $stmt_mascotas = $pdo->query($sql_mascotas);
    $mascotas = $stmt_mascotas->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error_mascotas = "Error al cargar mascotas: " . $e->getMessage();
    $mascotas = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Agendar Turno | Veterinaria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css"> 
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
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card container-custom">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0">Agendar Nuevo Turno/Cita</h4>
                    </div>
                    <div class="card-body">
                        
                        <?php if (isset($_GET['status'])): ?>
                            <div class="alert alert-<?= $_GET['status'] == 'success' ? 'success' : 'danger' ?>" role="alert">
                                <?= htmlspecialchars($_GET['message']) ?>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($error_mascotas)): ?>
                            <div class="alert alert-warning" role="alert">
                                <?= $error_mascotas ?> Por favor, registra una mascota primero.
                            </div>
                        <?php endif; ?>

                        <form action="../actions/guardar_turno.php" method="POST">
                            
                            <div class="mb-3">
                                <label for="id_mascota" class="form-label">Paciente (Mascota):</label>
                                <select class="form-select" id="id_mascota" name="id_mascota" required>
                                    <option value="">Seleccione una mascota...</option>
                                    <?php foreach ($mascotas as $m): ?>
                                        <option value="<?= $m['id_mascota'] ?>">
                                            <?= htmlspecialchars($m['nombre']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="fecha" class="form-label">Fecha del Turno:</label>
                                    <input type="date" class="form-control" id="fecha" name="fecha" min="<?= date('Y-m-d') ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="hora" class="form-label">Hora del Turno:</label>
                                    <input type="time" class="form-control" id="hora" name="hora" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="motivo" class="form-label">Motivo de la Cita:</label>
                                <textarea class="form-control" id="motivo" name="motivo" rows="3" required></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-success btn-lg mt-4 w-100">Confirmar Turno</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>