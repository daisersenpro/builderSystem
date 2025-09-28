<?php 

require_once "config/database.php";

class LocalController{

	/*=============================================
	Obtener categorías
	=============================================*/
	
	public function getCategories(){
		
		$database = new Database();
		$db = $database->getConnection();
		
		$sql = "SELECT id_category, name_category, date_created_category, date_updated_category FROM categories ORDER BY id_category ASC";
		
		$stmt = $db->prepare($sql);
		$stmt->execute();
		
		$results = $stmt->fetchAll(PDO::FETCH_OBJ);
		
		return (object) array(
			'status' => 200,
			'results' => $results
		);
	}

	/*=============================================
	Obtener módulos
	=============================================*/
	
	public function getModules(){
		
		$database = new Database();
		$db = $database->getConnection();
		
		$sql = "SELECT m.*, m.id_category_module as id_category, c.name_category 
				FROM modules m 
				LEFT JOIN categories c ON m.id_category_module = c.id_category 
				ORDER BY m.order_module ASC";
		
		$stmt = $db->prepare($sql);
		$stmt->execute();
		
		$results = $stmt->fetchAll(PDO::FETCH_OBJ);
		
		return (object) array(
			'status' => 200,
			'results' => $results
		);
	}

	/*=============================================
	Obtener landing por URL
	=============================================*/
	
	public function getLandingByUrl($url){
		
		$database = new Database();
		$db = $database->getConnection();
		
		$sql = "SELECT * FROM landings WHERE url_landing = :url LIMIT 1";
		
		$stmt = $db->prepare($sql);
		$stmt->bindParam(':url', $url);
		$stmt->execute();
		
		$results = $stmt->fetchAll(PDO::FETCH_OBJ);
		
		return (object) array(
			'status' => 200,
			'results' => $results
		);
	}

	/*=============================================
	Obtener todas las landings
	=============================================*/
	
	public function getLandings(){
		
		$database = new Database();
		$db = $database->getConnection();
		
		$sql = "SELECT * FROM landings ORDER BY date_created_landing DESC";
		
		$stmt = $db->prepare($sql);
		$stmt->execute();
		
		$results = $stmt->fetchAll(PDO::FETCH_OBJ);
		
		return (object) array(
			'status' => 200,
			'results' => $results
		);
	}

	/*=============================================
	Obtener grids
	=============================================*/
	
	public function getGrids(){
		
		$database = new Database();
		$db = $database->getConnection();
		
		$sql = "SELECT * FROM grids ORDER BY date_created_grid DESC";
		
		$stmt = $db->prepare($sql);
		$stmt->execute();
		
		$results = $stmt->fetchAll(PDO::FETCH_OBJ);
		
		return (object) array(
			'status' => 200,
			'results' => $results
		);
	}

	/*=============================================
	Crear landing
	=============================================*/
	
	public function createLanding($data){
		
		$database = new Database();
		$db = $database->getConnection();
		
		$sql = "INSERT INTO landings (title_landing, url_landing, domain_landing, plugins_landing, icon_landing, cover_landing, description_landing, img_landing, date_created_landing) 
				VALUES (:title, :url, :domain, :plugins, :icon, :cover, :description, :img, :date)";
		
		$stmt = $db->prepare($sql);
		$stmt->bindParam(':title', $data['title_landing']);
		$stmt->bindParam(':url', $data['url_landing']);
		$stmt->bindParam(':domain', $data['domain_landing']);
		$stmt->bindParam(':plugins', $data['plugins_landing']);
		$stmt->bindParam(':icon', $data['icon_landing']);
		$stmt->bindParam(':cover', $data['cover_landing']);
		$stmt->bindParam(':description', $data['description_landing']);
		$stmt->bindParam(':img', $data['img_landing']);
		$stmt->bindParam(':date', $data['date_created_landing']);
		
		if($stmt->execute()){
			return (object) array(
				'status' => 200,
				'message' => 'Landing creada exitosamente'
			);
		} else {
			return (object) array(
				'status' => 500,
				'error' => 'Error al crear la landing'
			);
		}
	}

}