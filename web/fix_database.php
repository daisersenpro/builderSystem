<?php
// Script para arreglar la base de datos

echo "<h2>Arreglando Base de Datos</h2>";

try {
    require_once "config/database.php";
    $database = new Database();
    $conn = $database->getConnection();
    
    if ($conn) {
        echo "<p>✅ Conexión a base de datos exitosa</p>";
        
        // Verificar si la columna img_landing existe
        $stmt = $conn->query("SHOW COLUMNS FROM landings LIKE 'img_landing'");
        if ($stmt->rowCount() == 0) {
            echo "<p>⚠️ Columna 'img_landing' no existe, agregándola...</p>";
            
            $sql = "ALTER TABLE landings ADD COLUMN img_landing TEXT DEFAULT NULL AFTER description_landing";
            $conn->exec($sql);
            echo "<p>✅ Columna 'img_landing' agregada exitosamente</p>";
        } else {
            echo "<p>✅ Columna 'img_landing' ya existe</p>";
        }
        
        // Verificar estructura de la tabla landings
        echo "<h3>Estructura actual de la tabla 'landings':</h3>";
        $stmt = $conn->query("DESCRIBE landings");
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>Campo</th><th>Tipo</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
        foreach ($columns as $column) {
            echo "<tr>";
            echo "<td>" . $column['Field'] . "</td>";
            echo "<td>" . $column['Type'] . "</td>";
            echo "<td>" . $column['Null'] . "</td>";
            echo "<td>" . $column['Key'] . "</td>";
            echo "<td>" . $column['Default'] . "</td>";
            echo "<td>" . $column['Extra'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        // Verificar estructura de la tabla codes
        echo "<h3>Estructura actual de la tabla 'codes':</h3>";
        $stmt = $conn->query("DESCRIBE codes");
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>Campo</th><th>Tipo</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
        foreach ($columns as $column) {
            echo "<tr>";
            echo "<td>" . $column['Field'] . "</td>";
            echo "<td>" . $column['Type'] . "</td>";
            echo "<td>" . $column['Null'] . "</td>";
            echo "<td>" . $column['Key'] . "</td>";
            echo "<td>" . $column['Default'] . "</td>";
            echo "<td>" . $column['Extra'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        echo "<div style='background: #d4edda; color: #155724; padding: 15px; border: 1px solid #c3e6cb; border-radius: 5px; margin: 10px 0;'>";
        echo "<h4>✅ Base de datos arreglada correctamente!</h4>";
        echo "<p>Ahora puedes probar crear un landing nuevamente.</p>";
        echo "</div>";
        
    } else {
        echo "<p>❌ No se pudo conectar a la base de datos</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}
?>







