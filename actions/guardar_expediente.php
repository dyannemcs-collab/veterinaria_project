<?php
// actions/guardar_expediente.php

require '../db/conexion.php'; 

$id_mascota = $_POST['id_mascota'] ?? null;

try {
    // 1. Obtener los datos del formulario
    $fecha_consulta = $_POST['fecha_consulta'] ?? null;
    $motivo_consulta = trim($_POST['motivo_consulta'] ?? '');
    $diagnostico = trim($_POST['diagnostico'] ?? '');
    $tratamiento = trim($_POST['tratamiento'] ?? '');
    $peso = $_POST['peso'] ?? null;
    $temperatura = $_POST['temperatura'] ?? null;
    $notas_adicionales = trim($_POST['notas_adicionales'] ?? '');

    // 2. Validación
    if (empty($id_mascota) || empty($fecha_consulta) || empty($motivo_consulta) || empty($diagnostico) || empty($peso) || empty($temperatura)) {
        throw new Exception("Faltan campos obligatorios (Fecha, Motivo, Diagnóstico, Peso, Temperatura).");
    }

    // 3. Preparar la inserción
    $sql = "INSERT INTO Expediente_Medico (id_mascota, fecha_consulta, motivo_consulta, diagnostico, tratamiento, peso, temperatura, notas_adicionales) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $pdo->prepare($sql);
    
    // 4. Ejecutar la consulta
    $stmt->execute([
        $id_mascota, 
        $fecha_consulta, 
        $motivo_consulta, 
        $diagnostico, 
        $tratamiento, 
        $peso, 
        $temperatura, 
        $notas_adicionales
    ]);

    // 5. Éxito: Redirección de vuelta al expediente
    $message = urlencode("El registro médico se guardó correctamente.");
    header("Location: ../views/ver_expediente.php?id=$id_mascota&status=success&message=$message");
    exit();

} catch (Exception $e) {
    // 6. Error: Redirección
    $message = urlencode("Error al guardar el registro médico: " . $e->getMessage());
    $redirect_url = $id_mascota ? "../views/ver_expediente.php?id=$id_mascota&status=error&message=$message" : "../views/listar_mascotas.php?status=error&message=$message";
    header("Location: $redirect_url");
    exit();
}