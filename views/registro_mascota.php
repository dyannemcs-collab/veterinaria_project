<?php
// views/registro_mascota.php
// Incluimos la conexión para la barra de navegación o lógica futura
require '../db/conexion.php'; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registro de Paciente | Veterinaria</title>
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
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Formulario de Registro de Nuevo Paciente</h4>
                    </div>
                    <div class="card-body">
                        
                        <?php if (isset($_GET['status']) && $_GET['status'] == 'error'): ?>
                            <div class="alert alert-danger" role="alert">
                                ❌ Error al registrar: <?= htmlspecialchars($_GET['message']) ?>
                            </div>
                        <?php endif; ?>

                        <form action="../actions/guardar_mascota.php" method="POST">
                            
                            <h5 class="mt-3 mb-3 text-secondary">Datos del Propietario</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="propietario_nombre" class="form-label">Nombre Completo:</label>
                                    <input type="text" class="form-control" id="propietario_nombre" name="propietario_nombre" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="telefono" class="form-label">Teléfono:</label>
                                    <input type="tel" class="form-control" id="telefono" name="telefono" required>
                                </div>
                                <div class="col-md-12">
                                    <label for="email" class="form-label">Email:</label>
                                    <input type="email" class="form-control" id="email" name="email">
                                </div>
                            </div>
                            
                            <hr class="my-4">
                            
                            <h5 class="mb-3 text-secondary">Datos de la Mascota</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="mascota_nombre" class="form-label">Nombre de la Mascota:</label>
                                    <input type="text" class="form-control" id="mascota_nombre" name="mascota_nombre" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="especie" class="form-label">Especie:</label>
                                    <select class="form-select" id="especie" name="especie" required>
                                        <option value="">Seleccione...</option>
                                        <option value="Canino">Canino</option>
                                        <option value="Felino">Felino</option>
                                        <option value="Ave">Ave</option>
                                        <option value="Otro">Otro</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="raza" class="form-label">Raza:</label>
                                    <input type="text" class="form-control" id="raza" name="raza">
                                </div>
                                <div class="col-md-6">
                                    <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento:</label>
                                    <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento">
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-success btn-lg mt-4 w-100">Registrar Paciente</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>