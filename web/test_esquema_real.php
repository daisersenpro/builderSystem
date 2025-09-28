<?php
// Script de prueba con el esquema real de la base de datos

echo "<h2>Prueba con Esquema Real de Base de Datos</h2>";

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
        
        // Probar creación de landing
        echo "<h3>3. Probando creación de landing:</h3>";
        
        require_once "controllers/local.controller.php";
        $localController = new LocalController();
        
        $testData = array(
            "title_landing" => "Landing de Prueba",
            "url_landing" => "landing-prueba",
            "domain_landing" => "http://prueba.com",
            "plugins_landing" => json_encode(array("plugin1", "plugin2")),
            "icon_landing" => "icon.png",
            "cover_landing" => "cover.jpg",
            "description_landing" => "Descripción de prueba",
            "img_landing" => "image.jpg",
            "date_created_landing" => date("Y-m-d")
        );
        
        $result = $localController->createLanding($testData);
        
        if ($result->status == 200) {
            echo "<p>✅ Landing creado exitosamente con ID: " . $result->results->lastId . "</p>";
            
            // Probar obtención de landings
            echo "<h3>4. Probando obtención de landings:</h3>";
            $landings = $localController->getLandings();
            
            if ($landings->status == 200) {
                echo "<p>✅ Landings obtenidos exitosamente. Total: " . count($landings->results) . "</p>";
                
                echo "<h4>Lista de landings:</h4>";
                echo "<ul>";
                foreach ($landings->results as $landing) {
                    echo "<li>ID: " . $landing->id_landing . " - Título: " . $landing->title_landing . " - URL: " . $landing->url_landing . "</li>";
                }
                echo "</ul>";
            } else {
                echo "<p>❌ Error al obtener landings: " . $landings->error . "</p>";
            }
            
        } else {
            echo "<p>❌ Error al crear landing: " . $result->error . "</p>";
        }
        
        // Probar obtención de grids
        echo "<h3>5. Probando obtención de grids:</h3>";
        $grids = $localController->getGrids();
        
        if ($grids->status == 200) {
            echo "<p>✅ Grids obtenidos exitosamente. Total: " . count($grids->results) . "</p>";
        } else {
            echo "<p>❌ Error al obtener grids: " . $grids->error . "</p>";
        }
        
    } else {
        echo "<p>❌ No se pudo establecer conexión con la base de datos</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}
?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { margin: 10px 0; }
th, td { padding: 8px; text-align: left; }
th { background-color: #f2f2f2; }
</style>







