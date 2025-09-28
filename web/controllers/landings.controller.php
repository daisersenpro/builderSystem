<?php 

require_once "local.controller.php";

class LandingsController{

	/*=============================================
	Gestión de Landings
	=============================================*/

	public function landingsManage(){

		if(isset($_POST["title_landing"])){

			echo '<script>
				fncMatPreloader("on");
				fncSweetAlert("loading", "Gestionando registro...", "");
			</script>';

			// Forzar el envío del output
			ob_flush();
			flush();

			try {
				/*=============================================
				Agrupar varios Items para BD
				=============================================*/
				
				$pluginsList = json_decode($_POST["pluginsList"]);
				$plugins_landing = array();

				if($pluginsList) {
					foreach ($pluginsList as $key => $value) {
						if(!empty($_POST["plugins_landing".$value])){
							$plugins_landing[$key] = urlencode($_POST["plugins_landing".$value]);
						}
					}
				}

				if(isset($_POST["idLanding"])){

					/*=============================================
					Actualizar registro usando base de datos local
					=============================================*/

					// Por ahora solo mostramos mensaje de actualización
					echo '<script>
						
						fncMatPreloader("off");
						fncFormatInputs();
						fncSweetAlert("success", "Funcionalidad de actualización en desarrollo", "'.$_SERVER["REQUEST_URI"].'");

					</script>';

				}else{

					/*=============================================
					Guardar registro usando base de datos local
					=============================================*/
					
					// Verificar que el controlador local existe
					if(!class_exists('LocalController')) {
						throw new Exception('LocalController no está disponible');
					}
					
					$localController = new LocalController();
					
					$data = array(
						"title_landing" => trim($_POST["title_landing"]),
						"url_landing" => $_POST["url_landing"],
						"domain_landing" => isset($_POST["domain_landing"]) ? trim($_POST["domain_landing"]) : null,
						"plugins_landing" => json_encode($plugins_landing),
						"icon_landing" => trim($_POST["icon_landing"]),
						"cover_landing" => trim($_POST["cover_landing"]),
						"description_landing" => trim($_POST["description_landing"]),
						"img_landing" => "image.jpg",
						"date_created_landing" => date("Y-m-d")
					);

					$save = $localController->createLanding($data);

					if($save->status == 200){

						echo '<script>
						
						fncMatPreloader("off");
						fncFormatInputs();
						fncSweetAlert("success", "Registro guardado con éxito", "/");

						</script>';

					}else{

						echo '<script>

						fncMatPreloader("off");
						fncFormatInputs();
						fncSweetAlert("error", "Error al guardar el registro: '.addslashes($save->error).'", "/");

						</script>';
					}

				}

			} catch (Exception $e) {
				echo '<script>

				fncMatPreloader("off");
				fncFormatInputs();
				fncSweetAlert("error", "Error: '.addslashes($e->getMessage()).'", "/");

				</script>';
			}

		}

	}

}