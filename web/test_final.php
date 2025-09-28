<?php
// Script de prueba final con la configuración correcta

echo "<h2>Prueba Final - Configuración Correcta</h2>";

echo "<h3>1. Probando conexión con puerto 3307:</h3>";

try {
    require_once "config/database.php";
    $database = new Database();
    $conn = $database->getConnection();
    
    if ($conn) {
        echo "<p>✅ Conexión exitosa con puerto 3307</p>";
        
        // Verificar estructura de la tabla landings
        echo "<h3>2. Estructura de la tabla landings:</h3>";
        $stmt = $conn->query("DESCRIBE landings");
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>Campo</th><th>Tipo</th><th>Null</th><th>Default</th></tr>";
        foreach ($columns as $column) {
            echo "<tr>";
            echo "<td>" . $column['Field'] . "</td>";
            echo "<td>" . $column['Type'] . "</td>";
            echo "<td>" . $column['Null'] . "</td>";
            echo "<td>" . ($column['Default'] ?? 'NULL') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        // Probar crear un landing
        echo "<h3>3. Probando creación de landing:</h3>";
        
        require_once "controllers/local.controller.php";
        $localController = new LocalController();
        
        $data = array(
            "title_landing" => "Landing de Prueba Final",
            "url_landing" => "landing-prueba-final-" . time(),
            "domain_landing" => null,
            "plugins_landing" => "[]",
            "icon_landing" => "https://via.placeholder.com/32x32",
            "cover_landing" => "https://via.placeholder.com/800x400",
            "description_landing" => "Descripción de prueba final",
            "keywords_landing" => "prueba, test, landing",
            "html_landing" => "<div>HTML de prueba</div>",
            "css_landing" => "/* CSS de prueba */",
            "javascript_landing" => "// JavaScript de prueba",
            "date_created_landing" => date("Y-m-d")
        );
        
        echo "<p>Datos a insertar:</p>";
        echo "<pre>" . print_r($data, true) . "</pre>";
        
        $result = $localController->createLanding($data);
        
        if ($result->status == 200) {
            echo "<div style='background: #d4edda; color: #155724; padding: 15px; border: 1px solid #c3e6cb; border-radius: 5px;'>";
            echo "<h4>✅ ¡Landing creado exitosamente!</h4>";
            echo "<p>ID del landing: " . $result->results->lastId . "</p>";
            echo "</div>";
            
            // Verificar que se creó correctamente
            echo "<h3>4. Verificando landing creado:</h3>";
            $stmt = $conn->prepare("SELECT * FROM landings WHERE id_landing = ?");
            $stmt->execute([$result->results->lastId]);
            $landing = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($landing) {
                echo "<p>✅ Landing encontrado en la base de datos:</p>";
                echo "<table border='1' style='border-collapse: collapse;'>";
                echo "<tr><th>Campo</th><th>Valor</th></tr>";
                foreach ($landing as $field => $value) {
                    echo "<tr>";
                    echo "<td><strong>$field</strong></td>";
                    echo "<td>" . htmlspecialchars($value ?? 'NULL') . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
            }
            
        } else {
            echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border: 1px solid #f5c6cb; border-radius: 5px;'>";
            echo "<h4>❌ Error al crear landing:</h4>";
            echo "<p>" . $result->error . "</p>";
            echo "</div>";
        }
        
    } else {
        echo "<p>❌ No se pudo conectar a la base de datos</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<h3>5. Información del sistema:</h3>";
echo "<p>Puerto configurado: 3307</p>";
echo "<p>Base de datos: builder</p>";
echo "<p>PHP Version: " . phpversion() . "</p>";
?>







