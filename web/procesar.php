<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validar campos
    $nombre_solicitante = trim($_POST['nombre_solicitante']);
    $nombre_mascota = trim($_POST['nombre_mascota']);
    $correo = trim($_POST['correo']);
    
    $errores = [];
    
    if (empty($nombre_solicitante)) {
        $errores[] = "El nombre del solicitante es requerido";
    }
    
    if (empty($nombre_mascota)) {
        $errores[] = "El nombre de la mascota es requerido";
    }
    
    if (empty($correo)) {
        $errores[] = "El correo electrónico es requerido";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El formato del correo electrónico no es válido";
    }
    
    if (empty($errores)) {
        try {
            $database = new Database();
            $db = $database->getConnection();
            
            // Usar consulta preparada para prevenir inyección SQL
            $query = "INSERT INTO solicitudes_adopcion 
                     (nombre_solicitante, nombre_mascota, correo) 
                     VALUES (:nombre_solicitante, :nombre_mascota, :correo)";
            
            $stmt = $db->prepare($query);
            
            // Bind parameters
            $stmt->bindParam(':nombre_solicitante', $nombre_solicitante);
            $stmt->bindParam(':nombre_mascota', $nombre_mascota);
            $stmt->bindParam(':correo', $correo);
            
            if ($stmt->execute()) {
                header("Location: index.php?success=1");
                exit();
            } else {
                $errores[] = "Error al guardar la solicitud";
            }
            
        } catch(PDOException $exception) {
            $errores[] = "Error de base de datos: " . $exception->getMessage();
        }
    }
    
    // Si hay errores, redirigir con mensajes de error
    if (!empty($errores)) {
        $error_string = implode("|", $errores);
        header("Location: index.php?error=" . urlencode($error_string));
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>
