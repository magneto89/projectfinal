<?php
// require_once "models/Rol.php";
class User {
  // 1ra Parte: Atributos
  private $dbh;
  private $user_code;
  private $user_name;
  private $user_lastname;
  private $user_id;
  private $user_email;
  private $user_pass;
  private $user_state;
  private Rol $rol; // <-- Aquí se implementa la relación 

  // 2da Parte: Sobrecarga Constructores
  public function __construct() {
    try {
      $this->dbh = DataBase::connection();
      $a = func_get_args();
      $i = func_num_args();
      if (method_exists($this, $f = '__construct' . $i)) {
        call_user_func_array(array($this, $f), $a);
      }
    } catch (Exception $e) {
      die($e->getMessage());
    }
  }

  # Constructor: Objeto 00 parámetros
  public function __construct0() {
  }

  # Constructor: Objeto 02 parámetros. Iniciar Sesión
  public function __construct2($user_email, $user_pass) {
    $this->user_email = $user_email;
    $this->user_pass = $user_pass;
  }

  # Constructor: Objeto 08 parámetros
  public function __construct8($user_code, $user_name, $user_lastname, $user_id, $user_email, $user_pass, $user_state, Rol $rol) {
    $this->user_code = $user_code;
    $this->user_name = $user_name;
    $this->user_lastname = $user_lastname;
    $this->user_id = $user_id;
    $this->user_email = $user_email;
    $this->user_pass = $user_pass;
    $this->user_state = $user_state;
    $this->rol = $rol; // Asignación de la relación
  }

  # Constructor: Objeto 09 parámetros

  // 3ra Parte: Setter y Getters

  # Código Usuario
  public function setUserCode($user_code) {
    $this->user_code = $user_code;
  }
  public function getUserCode() {
    return $this->user_code;
  }
  # Nombre Usuario
  public function setUserName($user_name) {
    $this->user_name = $user_name;
  }
  public function getUserName() {
    return $this->user_name;
  }
  # Apellido Usuario
  public function setUserLastName($user_lastname) {
    $this->user_lastname = $user_lastname;
  }
  public function getUserLastName() {
    return $this->user_lastname;
  }
  # Identificación Usuario
  public function setUserId($user_id) {
    $this->user_id = $user_id;
  }
  public function getUserId() {
    return $this->user_id;
  }
  # Email Usuario
  public function setUserEmail($user_email) {
    $this->user_email = $user_email;
  }
  public function getUserEmail() {
    return $this->user_email;
  }
  # Contraseña Usuario
  public function setUserPass($user_pass) {
    $this->user_pass = $user_pass;
  }
  public function getUserPass() {
    return $this->user_pass;
  }
  # Estado Usuario
  public function setUserState($user_state) {
    $this->user_state = $user_state;
  }
  public function getUserState() {
    return $this->user_state;
  }

  // --- Método de la relación ---    
  public function getRol(): Rol {
    return $this->rol;
  }

  // Aunque el diagrama no lo muestra, es buena práctica permitir cambiar el rol
  public function setRol(Rol $rol): void {
    $this->rol = $rol;
  }

  // 4ta Parte: Métodos de Persistencia a la DB (CRUD)

  // C: (Create). Registrar Usuario
  public function create_user() {
    try {
      $sql = 'INSERT INTO USERS VALUES (
                :rolCode,
                :userCode,
                :userName,
                :userLastName,
                :userId,
                :userEmail,
                :userPass,
                :userState
              )';
      $stmt = $this->dbh->prepare($sql);
      $stmt->bindValue('rolCode', $this->getRol()->getRolCode());
      $stmt->bindValue('userCode', $this->getUserCode());
      $stmt->bindValue('userName', $this->getUserName());
      $stmt->bindValue('userLastName', $this->getUserLastName());
      $stmt->bindValue('userId', $this->getUserId());
      $stmt->bindValue('userEmail', $this->getUserEmail());
      $stmt->bindValue('userPass', sha1($this->getUserPass()));
      $stmt->bindValue('userState', $this->getUserState());
      $stmt->execute();
    } catch (Exception $e) {
      die($e->getMessage());
    }
  }

  // R: (Read). Consultar Roles
  public function read_users() {
    try {
      $userList = [];
      $sql = 'SELECT * FROM USERS';
      $stmt = $this->dbh->query($sql);
      foreach ($stmt->fetchAll() as $user) {
        $rol = new Rol();
        $rol = $rol->getrol_bycode($user['rol_code']);
        $userObj = new User(
          $user['user_code'],
          $user['user_name'],
          $user['user_lastname'],
          $user['user_id'],
          $user['user_email'],
          $user['user_pass'],
          $user['user_state'],
          $rol
        );        
        array_push($userList, $userObj);
      }
      return $userList;
    } catch (Exception $e) {
      die($e->getMessage());
    }
  }
  // Obtener usuario por id
  public function getuser_bycode($user_code) {
      try {
        $sql = 'SELECT * FROM USERS WHERE user_code = :userCode';
        $stmt = $this->dbh->prepare($sql);
        $stmt->bindValue('userCode', $user_code);
        $stmt->execute();
        $userDB = $stmt->fetch();
        $rol = new Rol;
        $rol = $rol->getrol_bycode($userDB['rol_code']);
        $user = new User(
          $userDB['user_code'],
          $userDB['user_name'],
          $userDB['user_lastname'],
          $userDB['user_id'],
          $userDB['user_email'],
          $userDB['user_pass'],
          $userDB['user_state'],
          $rol
          );
        return $user;
      } catch (Exception $e) {
        die($e->getMessage());
      }
    }
    // Actualizar Usuario
  public function update_user() {
    try {
      $sql = 'UPDATE USERS SET 
                rol_code = :rolCode, 
                user_name = :userName,
                user_lastname = :userLastName, 
                user_id = :userId, 
                user_email = :userEmail, 
                user_pass = :userPass, 
                user_state = :userState
              WHERE user_code = :userCode';
      $stmt = $this->dbh->prepare($sql);
      $stmt->bindValue('userCode', $this->getUserCode());
      $stmt->bindValue('rolCode', $this->getRol()->getRolCode());
      $stmt->bindValue('userName', $this->getUserName());
      $stmt->bindValue('userLastName', $this->getUserLastName());
      $stmt->bindValue('userId', $this->getUserId());
      $stmt->bindValue('userEmail', $this->getUserEmail());
      $stmt->bindValue('userPass', $this->getUserPass());
      $stmt->bindValue('userState', $this->getUserState());
      $stmt->execute();
    } catch (Exception $e) {
      die($e->getMessage());
    }
}
 // Eliminar Usuario
 public function delete_user($user_code) {
  try {
    $sql = 'DELETE FROM USERS WHERE user_code = :userCode';
    $stmt = $this->dbh->prepare($sql);
    $stmt->bindValue('userCode', $user_code);
    $stmt->execute();
  }catch (Exception $e) {
    die($e->getMessage());
  }
 }
}
?>
