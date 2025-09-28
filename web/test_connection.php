<?php
// Script de prueba para verificar la conexión a la base de datos

echo "<h2>Prueba de Conexión a la Base de Datos</h2>";

// Probar diferentes configuraciones de conexión
$configs = [
    ['host' => 'localhost', 'port' => '3306', 'user' => 'root', 'pass' => ''],
    ['host' => 'localhost', 'port' => '3307', 'user' => 'root', 'pass' => ''],
    ['host' => '127.0.0.1', 'port' => '3306', 'user' => 'root', 'pass' => ''],
    ['host' => '127.0.0.1', 'port' => '3307', 'user' => 'root', 'pass' => ''],
];

foreach ($configs as $i => $config) {
    echo "<h3>Configuración " . ($i + 1) . ":</h3>";
    echo "<p>Host: {$config['host']}, Puerto: {$config['port']}, Usuario: {$config['user']}, Contraseña: " . (empty($config['pass']) ? 'Vacía' : 'Configurada') . "</p>";
    
    try {
        $dsn = "mysql:host={$config['host']};port={$config['port']};charset=utf8";
        $pdo = new PDO($dsn, $config['user'], $config['pass']);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        echo "<p style='color: green;'>✅ Conexión exitosa!</p>";
        
        // Verificar si la base de datos 'builder' existe
        $stmt = $pdo->query("SHOW DATABASES LIKE 'builder'");
        if ($stmt->rowCount() > 0) {
            echo "<p style='color: green;'>✅ Base de datos 'builder' existe</p>";
            
            // Probar conexión a la base de datos builder
            try {
                $dsn_builder = "mysql:host={$config['host']};port={$config['port']};dbname=builder;charset=utf8";
                $pdo_builder = new PDO($dsn_builder, $config['user'], $config['pass']);
                $pdo_builder->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                echo "<p style='color: green;'>✅ Conexión a la base de datos 'builder' exitosa!</p>";
                
                // Verificar tablas
                $stmt = $pdo_builder->query("SHOW TABLES");
                $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
                echo "<p>Tablas encontradas: " . implode(', ', $tables) . "</p>";
                
                // Esta es la configuración que funciona
                echo "<div style='background: #d4edda; color: #155724; padding: 10px; border: 1px solid #c3e6cb; border-radius: 5px; margin: 10px 0;'>";
                echo "<h4>🎉 ¡Configuración que funciona!</h4>";
                echo "<p>Usa esta configuración en tu archivo database.php:</p>";
                echo "<pre>";
                echo "private \$host = '{$config['host']}';\n";
                echo "private \$port = '{$config['port']}';\n";
                echo "private \$username = '{$config['user']}';\n";
                echo "private \$password = '{$config['pass']}';";
                echo "</pre>";
                echo "</div>";
                
                break; // Salir del bucle si encontramos una configuración que funciona
                
            } catch (PDOException $e) {
                echo "<p style='color: red;'>❌ Error al conectar a la base de datos 'builder': " . $e->getMessage() . "</p>";
            }
        } else {
            echo "<p style='color: orange;'>⚠️ Base de datos 'builder' no existe</p>";
        }
        
    } catch (PDOException $e) {
        echo "<p style='color: red;'>❌ Error de conexión: " . $e->getMessage() . "</p>";
    }
    
    echo "<hr>";
}

echo "<h3>Información del Sistema:</h3>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p>PDO MySQL disponible: " . (extension_loaded('pdo_mysql') ? 'Sí' : 'No') . "</p>";

// Verificar si XAMPP está corriendo
$ports = [3306, 3307, 80, 443];
echo "<h3>Puertos de XAMPP:</h3>";
foreach ($ports as $port) {
    $connection = @fsockopen('localhost', $port, $errno, $errstr, 5);
    if (is_resource($connection)) {
        echo "<p>Puerto $port: ✅ Abierto</p>";
        fclose($connection);
    } else {
        echo "<p>Puerto $port: ❌ Cerrado</p>";
    }
}
?>

