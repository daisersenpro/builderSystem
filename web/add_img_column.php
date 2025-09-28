<?php
// Script para agregar la columna img_landing si no existe

echo "<h2>Agregando Columna img_landing</h2>";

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
            
            // Agregar la columna img_landing
            $sql = "ALTER TABLE landings ADD COLUMN img_landing TEXT DEFAULT NULL AFTER description_landing";
            $conn->exec($sql);
            echo "<p>✅ Columna 'img_landing' agregada exitosamente</p>";
        } else {
            echo "<p>✅ Columna 'img_landing' ya existe</p>";
        }
        
        // Verificar la estructura actualizada
        echo "<h3>Estructura actualizada de la tabla 'landings':</h3>";
        $stmt = $conn->query("DESCRIBE landings");
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr style='background: #f8f9fa;'><th>Campo</th><th>Tipo</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
        foreach ($columns as $column) {
            $highlight = ($column['Field'] == 'img_landing') ? 'style="background: #d4edda;"' : '';
            echo "<tr $highlight>";
            echo "<td><strong>" . $column['Field'] . "</strong></td>";
            echo "<td>" . $column['Type'] . "</td>";
            echo "<td>" . $column['Null'] . "</td>";
            echo "<td>" . $column['Key'] . "</td>";
            echo "<td>" . ($column['Default'] ?? 'NULL') . "</td>";
            echo "<td>" . $column['Extra'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        // Probar una consulta para verificar que funciona
        echo "<h3>Probando consulta:</h3>";
        $stmt = $conn->query("SELECT id_landing, title_landing, img_landing FROM landings LIMIT 3");
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (count($results) > 0) {
            echo "<p>✅ Consulta exitosa. Datos encontrados:</p>";
            echo "<table border='1' style='border-collapse: collapse;'>";
            echo "<tr><th>ID</th><th>Título</th><th>Imagen</th></tr>";
            foreach ($results as $row) {
                echo "<tr>";
                echo "<td>" . $row['id_landing'] . "</td>";
                echo "<td>" . $row['title_landing'] . "</td>";
                echo "<td>" . ($row['img_landing'] ?? 'NULL') . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>ℹ️ No hay landings en la base de datos aún</p>";
        }
        
        echo "<div style='background: #d4edda; color: #155724; padding: 15px; border: 1px solid #c3e6cb; border-radius: 5px; margin: 10px 0;'>";
        echo "<h4>✅ ¡Problema solucionado!</h4>";
        echo "<p>La columna 'img_landing' ha sido agregada correctamente. Ahora puedes crear landings sin warnings.</p>";
        echo "<p><a href='/builder/web/test_form.php' class='btn btn-primary'>Probar Crear Landing</a></p>";
        echo "</div>";
        
    } else {
        echo "<p>❌ No se pudo conectar a la base de datos</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}
?>







