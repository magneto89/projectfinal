<?php
require_once "models/Rol.php";
require_once "models/User.php";
class Users {
  public function main() {}
  
  // C: (Create). Registrar Usuario
  public function userRegister() {
    if ($_SERVER['REQUEST_METHOD'] == 'GET') {
      $roles = new Rol();
      $roles= $roles->read_roles();
      require_once "views/userRegister.view.php";
    }
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $rol = new Rol();
      $rol = $rol->getrol_bycode($_POST['rol_code']);
      $user = new User(
        null,
        $_POST['user_name'],
        $_POST['user_lastname'],
        $_POST['user_id'],
        $_POST['user_email'],
        $_POST['user_pass'],
        $_POST['user_state'],
        $rol
      );
      $user->create_user();
      header("Location: ?c=Users&a=getAllUsers");
    }
  }
  // R: (Read). Consultar Usuarios
  public function getAllUsers() {
    $state = ['Inactivo', 'Activo'];
    $users = new User;
    $users = $users->read_users();
    require_once "views/getAllUsers.view.php";
  }
  // R: (Read). Consultar un Usuario
  public function getUserById() {
    $user = new User();
    $user = $user->getuser_bycode($_GET['idUser']);
    require_once "views/getUserById.view.php";
  }
  // U: (Update). Actualizar Usuario
  public function userUpdate() {
    // Obtener el Usuario por Id
    if ($_SERVER['REQUEST_METHOD'] == 'GET') {
      $roles = new Rol();
      $roles = $roles->read_roles();
      $user = new User();
      $user = $user->getuser_bycode($_GET['idUser']);
      require_once "views/userUpdate.view.php";
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      // Actualizar el usuario
      $rol = new Rol();
      $rol = $rol->getrol_bycode($_POST['rol_code']);
      $userUpdate = new User(
          $_POST['user_code'],
          $_POST['user_name'],
          $_POST['user_lastname'],
          $_POST['user_id'],
          $_POST['user_email'],
          $_POST['user_pass'],
          $_POST['user_state'],
          $rol
      );
      $userUpdate->update_user();
      header("Location: ?c=Users&a=getAllUsers");
    }
  }
  // D: (Delete). Elimnar Usuario
  public function userDelete() {
    $user = new User ();
    $user->delete_user($_GET['idUser']);
    header("Location: ?c=Users&a=getAllUsers");
  }
}
?>
  
  


 