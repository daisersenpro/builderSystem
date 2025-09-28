<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Form - Landing Page Builder</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Test de Formulario de Landing</h2>
        
        <form method="post" action="">
            <div class="mb-3">
                <label for="title_landing" class="form-label">Título de la página</label>
                <input type="text" class="form-control" id="title_landing" name="title_landing" value="Mi Landing de Prueba" required>
            </div>
            
            <div class="mb-3">
                <label for="url_landing" class="form-label">URL de la página</label>
                <input type="text" class="form-control" id="url_landing" name="url_landing" value="mi-landing-prueba" required>
            </div>
            
            <div class="mb-3">
                <label for="icon_landing" class="form-label">Icono de la página</label>
                <input type="url" class="form-control" id="icon_landing" name="icon_landing" value="https://via.placeholder.com/32x32">
            </div>
            
            <div class="mb-3">
                <label for="cover_landing" class="form-label">Portada de la página</label>
                <input type="url" class="form-control" id="cover_landing" name="cover_landing" value="https://via.placeholder.com/800x400">
            </div>
            
            <div class="mb-3">
                <label for="description_landing" class="form-label">Descripción de la página</label>
                <textarea class="form-control" id="description_landing" name="description_landing" rows="3">Esta es una descripción de prueba para mi landing page.</textarea>
            </div>
            
            <input type="hidden" name="pluginsList" value="[]">
            
            <button type="submit" class="btn btn-primary">Probar Guardado</button>
        </form>
        
        <?php
        if ($_POST) {
            echo "<div class='mt-4'>";
            echo "<h3>Datos recibidos:</h3>";
            echo "<pre>" . print_r($_POST, true) . "</pre>";
            
            echo "<h3>Probando guardado:</h3>";
            
            try {
                require_once "controllers/local.controller.php";
                
                $localController = new LocalController();
                
                $data = array(
                    "title_landing" => trim($_POST["title_landing"]),
                    "url_landing" => $_POST["url_landing"],
                    "domain_landing" => null,
                    "plugins_landing" => "[]",
                    "icon_landing" => trim($_POST["icon_landing"]),
                    "cover_landing" => trim($_POST["cover_landing"]),
                    "description_landing" => trim($_POST["description_landing"]),
                    "img_landing" => "image.jpg",
                    "date_created_landing" => date("Y-m-d")
                );
                
                echo "<p>Intentando guardar...</p>";
                $result = $localController->createLanding($data);
                
                if ($result->status == 200) {
                    echo "<div class='alert alert-success'>✅ Landing guardado exitosamente! ID: " . $result->results->lastId . "</div>";
                } else {
                    echo "<div class='alert alert-danger'>❌ Error: " . $result->error . "</div>";
                }
                
            } catch (Exception $e) {
                echo "<div class='alert alert-danger'>❌ Excepción: " . $e->getMessage() . "</div>";
            }
            
            echo "</div>";
        }
        ?>
    </div>
</body>
</html>







