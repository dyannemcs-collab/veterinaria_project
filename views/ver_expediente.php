<?php
// views/ver_expediente.php
require '../db/conexion.php'; 

$id_mascota = $_GET['id'] ?? null;

if (!$id_mascota) {
    // Si no hay ID, redirige o muestra un error
    header("Location: listar_mascotas.php?status=error&message=" . urlencode("ID de mascota no especificado."));
    exit();
}

try {
    // 1. Obtener la información de la mascota
    $sql_mascota = "SELECT * FROM Mascotas WHERE id_mascota = ?";
    $stmt_mascota = $pdo->prepare($sql_mascota);
    $stmt_mascota->execute([$id_mascota]);
    $mascota = $stmt_mascota->fetch(PDO::FETCH_ASSOC);

    if (!$mascota) {
        throw new Exception("Mascota no encontrada.");
    }

    // 2. Obtener el historial médico de la mascota (último primero)
    $sql_historial = "SELECT * FROM Expediente_Medico WHERE id_mascota = ? ORDER BY fecha_consulta DESC";
    $stmt_historial = $pdo->prepare($sql_historial);
    $stmt_historial->execute([$id_mascota]);
    $historial = $stmt_historial->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    // Si hay un error, lo mostramos o redirigimos
    $error_message = $e->getMessage();
}

// Para usar en el formulario de agregar consulta
$hoy = date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Expediente de <?= htmlspecialchars($mascota['nombre'] ?? 'Mascota') ?> | Veterinaria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>
    
    <nav class="navbar navbar-expand-lg header-custom sticky-top">
        <div class="container container-fluid">
            <a class="navbar-brand text-white fw-bold" href="../index.php">
                <img src="./imagenes/logo.jpg"alt="Logo Veterinaria" height="40" class="me-2 rounded-circle">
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
        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error_message) ?></div>
        <?php else: ?>
            
            <div class="row mb-4">
                <div class="col-12">
                    <div class="container-custom p-4 bg-light">
                        <div class="d-flex justify-content-between align-items-center">
                            <h2 class="mb-0 text-success"><i class="fas fa-paw"></i> Expediente de: <?= htmlspecialchars($mascota['nombre']) ?></h2>
                            <a href="listar_mascotas.php" class="btn btn-secondary">Volver al Listado</a>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-4"><strong>Especie:</strong> <?= htmlspecialchars($mascota['especie']) ?></div>
                            <div class="col-md-4"><strong>Raza:</strong> <?= htmlspecialchars($mascota['raza']) ?></div>
                            <div class="col-md-4"><strong>Dueño:</strong> <?= htmlspecialchars($mascota['nombre_dueno']) ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <?php if (isset($_GET['status'])): ?>
                <div class="alert alert-<?= $_GET['status'] == 'success' ? 'success' : 'danger' ?>" role="alert">
                    <?= htmlspecialchars($_GET['message']) ?>
                </div>
            <?php endif; ?>

            <ul class="nav nav-tabs" id="expedienteTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="historial-tab" data-bs-toggle="tab" data-bs-target="#historial" type="button" role="tab" aria-controls="historial" aria-selected="true">Historial de Consultas (<?= count($historial) ?>)</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="nuevo-tab" data-bs-toggle="tab" data-bs-target="#nuevo" type="button" role="tab" aria-controls="nuevo" aria-selected="false">➕ Nuevo Registro Médico</button>
                </li>
            </ul>

            <div class="tab-content container-custom p-4 border border-top-0">
                
                <div class="tab-pane fade show active" id="historial" role="tabpanel" aria-labelledby="historial-tab">
                    <?php if (count($historial) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Motivo</th>
                                        <th>Diagnóstico</th>
                                        <th>Tratamiento</th>
                                        <th>Detalles</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($historial as $h): ?>
                                        <tr>
                                            <td><?= date('d/m/Y', strtotime($h['fecha_consulta'])) ?></td>
                                            <td><?= htmlspecialchars($h['motivo_consulta']) ?></td>
                                            <td>
                                                <span class="d-inline-block text-truncate" style="max-width: 250px;">
                                                    <?= htmlspecialchars($h['diagnostico']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="d-inline-block text-truncate" style="max-width: 250px;">
                                                    <?= htmlspecialchars($h['tratamiento']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-info" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#modalDetalle<?= $h['id_expediente'] ?>">
                                                    Ver Más
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning text-center">No hay registros médicos para esta mascota. Agrega uno nuevo en la pestaña "Nuevo Registro Médico".</div>
                    <?php endif; ?>
                </div>

                <div class="tab-pane fade" id="nuevo" role="tabpanel" aria-labelledby="nuevo-tab">
                    <h5 class="mb-3">Añadir Nueva Consulta Médica</h5>
                    <form action="../actions/guardar_expediente.php" method="POST">
                        <input type="hidden" name="id_mascota" value="<?= $id_mascota ?>">

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="fecha_consulta" class="form-label">Fecha de Consulta:</label>
                                <input type="date" class="form-control" id="fecha_consulta" name="fecha_consulta" value="<?= $hoy ?>" required>
                            </div>
                            <div class="col-md-3">
                                <label for="peso" class="form-label">Peso (kg):</label>
                                <input type="number" step="0.01" class="form-control" id="peso" name="peso" placeholder="Ej: 5.5" required>
                            </div>
                            <div class="col-md-3">
                                <label for="temperatura" class="form-label">Temp. (°C):</label>
                                <input type="number" step="0.1" class="form-control" id="temperatura" name="temperatura" placeholder="Ej: 38.5" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="motivo_consulta" class="form-label">Motivo de la Consulta:</label>
                            <textarea class="form-control" id="motivo_consulta" name="motivo_consulta" rows="2" required></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="diagnostico" class="form-label">Diagnóstico:</label>
                            <textarea class="form-control" id="diagnostico" name="diagnostico" rows="3" required></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="tratamiento" class="form-label">Tratamiento e Indicaciones:</label>
                            <textarea class="form-control" id="tratamiento" name="tratamiento" rows="3"></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="notas_adicionales" class="form-label">Notas Adicionales:</label>
                            <textarea class="form-control" id="notas_adicionales" name="notas_adicionales" rows="2"></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-success btn-lg mt-4 w-100">Guardar Expediente</button>
                    </form>
                </div>

            </div>

            <?php foreach ($historial as $h): ?>
            <div class="modal fade" id="modalDetalle<?= $h['id_expediente'] ?>" tabindex="-1" aria-labelledby="modalDetalleLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header bg-info text-white">
                            <h5 class="modal-title" id="modalDetalleLabel">Detalles de Consulta - <?= date('d/m/Y', strtotime($h['fecha_consulta'])) ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p><strong>Motivo:</strong> <?= htmlspecialchars($h['motivo_consulta']) ?></p>
                            <p><strong>Peso / Temperatura:</strong> <?= htmlspecialchars($h['peso']) ?> kg / <?= htmlspecialchars($h['temperatura']) ?> °C</p>
                            <hr>
                            <p><strong>Diagnóstico:</strong></p>
                            <p class="alert alert-light border"><?= nl2br(htmlspecialchars($h['diagnostico'])) ?></p>
                            <p><strong>Tratamiento:</strong></p>
                            <p class="alert alert-light border"><?= nl2br(htmlspecialchars($h['tratamiento'])) ?></p>
                            <?php if (!empty($h['notas_adicionales'])): ?>
                                <p><strong>Notas Adicionales:</strong></p>
                                <p class="alert alert-light border"><?= nl2br(htmlspecialchars($h['notas_adicionales'])) ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

        <?php endif; ?>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>