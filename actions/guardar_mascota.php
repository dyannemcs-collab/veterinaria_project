<?php
// actions/guardar_mascota.php

// 1. Incluir la conexión a la base de datos (Sube un nivel, entra a db)
require '../db/conexion.php'; 

try {
    // --- 2. Obtener y Sanitizar los Datos ---
    
    // Propietario
    $prop_nombre = trim($_POST['propietario_nombre'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // Mascota
    $mascota_nombre = trim($_POST['mascota_nombre'] ?? '');
    $especie = $_POST['especie'] ?? '';
    $raza = trim($_POST['raza'] ?? '');
    $fecha_nacimiento = $_POST['fecha_nacimiento'] ?? null;
    
    // --- 3. Validación Mínima ---
    if (empty($prop_nombre) || empty($telefono) || empty($mascota_nombre) || empty($especie)) {
        throw new Exception("Faltan datos obligatorios del Propietario o Mascota.");
    }

    // --- 4. Inserción del Propietario ---
    
    // Intentar buscar si el propietario ya existe por email o teléfono para evitar duplicados
    $sql_check = "SELECT id_propietario FROM Propietarios WHERE email = ? OR telefono = ?";
    $stmt_check = $pdo->prepare($sql_check);
    $stmt_check->execute([$email, $telefono]);
    $propietario_existente = $stmt_check->fetch();

    if ($propietario_existente) {
        // Usar el ID del propietario existente
        $id_propietario = $propietario_existente['id_propietario'];
    } else {
        // Insertar el nuevo propietario
        $sql_prop = "INSERT INTO Propietarios (nombre, telefono, email) VALUES (?, ?, ?)";
        $stmt_prop = $pdo->prepare($sql_prop);
        $stmt_prop->execute([$prop_nombre, $telefono, $email]);
        
        // Obtener el ID del propietario recién insertado
        $id_propietario = $pdo->lastInsertId();
    }

    // --- 5. Inserción de la Mascota ---
    
    $sql_mascota = "INSERT INTO Mascotas (id_propietario, nombre, especie, raza, fecha_nacimiento) 
                    VALUES (?, ?, ?, ?, ?)";
    $stmt_mascota = $pdo->prepare($sql_mascota);
    $stmt_mascota->execute([$id_propietario, $mascota_nombre, $especie, $raza, $fecha_nacimiento]);

    // --- 6. Éxito: Redirección ---
    
    // Redirigir al index con un mensaje de éxito
    header("Location: ../index.php?status=success&message=" . urlencode("Paciente '" . $mascota_nombre . "' registrado exitosamente."));
    exit();

} catch (Exception $e) {
    // --- 7. Error: Redirección ---
    
    // Redirigir de vuelta al formulario con un mensaje de error
    header("Location: ../views/registro_mascota.php?status=error&message=" . urlencode($e->getMessage()));
    exit();
}