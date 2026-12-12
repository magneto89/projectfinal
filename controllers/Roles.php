<?php
  require_once "models/Rol.php";
	class Roles{
		public function main(){
      echo "Estoy en el controlador Rol";
    }
    // C:(Create) Registrar Rol
		public function rolRegister(){
      if ($_SERVER['REQUEST_METHOD'] == 'GET') {
        require_once "views/rolRegister.view.php";
      }
      if ($_SERVER['REQUEST_METHOD'] == 'POST') {
       $rol = new Rol(null, $_POST['rol_name']);  
       $rol->create_rol();
       header('Location: ?c=Roles&a=getAllRoles');
      }
    }
    // R:(Read) Consultar Roles
    public function getAllRoles(){
      $roles = new Rol;
      $roles = $roles->read_roles();
      require_once "views/getAllRoles.view.php";
    }
    // R:(Read) Consultar un Rol 
    public function getRolById(){
      $rol = new Rol();
      $rol = $rol->getrol_bycode($_GET['idRol']);
      require_once "views/getRolById.view.php";
    }
    // U:(Update) Actualizar Rol
    public function RolUpdate(){
      // Obtener el rol ID
      if ($_SERVER['REQUEST_METHOD'] == 'GET') {
      $rol = new Rol();
      $rol=$rol->getrol_bycode($_GET['idRol']);
      require_once "views/rolUpdate.view.php";
      }
      if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      // Actualizar el rol
      $rolUpdate=new Rol;
      $rolUpdate->setRolCode($_POST['rol_code']);
      $rolUpdate->setRolName($_POST['rol_name']);
      $rolUpdate->update_rol();
      header('Location: ?c=Roles&a=getAllRoles');
    }
    }
    // D:(Delete) Eliminar Rol
    public function rolDelete(){
      $rol = new Rol();
      $rol->delete_rol($_GET['idRol']);
      header('Location: ?c=Roles&a=getAllRoles');
    }
	}
?>





  