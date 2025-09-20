<?php
include 'db.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "SELECT id, nombre_solicitante, nombre_mascota, correo, fecha_registro 
              FROM solicitudes_adopcion 
              ORDER BY fecha_registro DESC";
    
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        echo '<table>';
        echo '<tr>
                <th>ID</th>
                <th>Solicitante</th>
                <th>Mascota</th>
                <th>Correo</th>
                <th>Fecha de Registro</th>
              </tr>';
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo '<tr>';
            echo '<td>' . htmlspecialchars($row['id']) . '</td>';
            echo '<td>' . htmlspecialchars($row['nombre_solicitante']) . '</td>';
            echo '<td>' . htmlspecialchars($row['nombre_mascota']) . '</td>';
            echo '<td>' . htmlspecialchars($row['correo']) . '</td>';
            echo '<td>' . htmlspecialchars($row['fecha_registro']) . '</td>';
            echo '</tr>';
        }
        
        echo '</table>';
    } else {
        echo '<p>No hay solicitudes registradas aún.</p>';
    }
    
} catch(PDOException $exception) {
    echo '<p class="error">Error al cargar las solicitudes: ' . $exception->getMessage() . '</p>';
}
?>
