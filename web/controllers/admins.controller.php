<?php 

class AdminsController{

	/*=============================================
	Login de adminstradores
	=============================================*/	

	public function login(){

		if(isset($_POST["email_admin"])){

			// Credenciales hardcodeadas temporalmente (reemplazar con base de datos local)
			$validCredentials = array(
				'admin@builder.com' => 'password'
			);

			$email = $_POST["email_admin"];
			$password = $_POST["password_admin"];

			// Verificar credenciales
			if(isset($validCredentials[$email]) && $validCredentials[$email] === $password){

				// Crear objeto de admin simulado
				$admin = (object) array(
					'id_admin' => 1,
					'email_admin' => $email,
					'token_admin' => 'temp_token_' . time(),
					'date_created_admin' => date('Y-m-d'),
					'date_updated_admin' => date('Y-m-d H:i:s')
				);

				$_SESSION["admin"] = $admin;
				
				echo '<script>

				localStorage.setItem("token-admin","'.$admin->token_admin.'");
				window.location = "/";

				</script>';

			}else{

				$error = "Credenciales incorrectas";

				echo '<div class="alert alert-danger mt-3">Error al ingresar: '.$error.'</div>';

			}

		}


	}


}
