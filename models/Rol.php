<?php
class Rol {
  private $dbh;
  private $rol_code;
  private $rol_name;

  public function __construct(){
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

  public function __construct0(){}

  # Constructor: Objeto 02 parámetros
  public function __construct2($rol_code, $rol_name){
    $this->rol_code = $rol_code;
    $this->rol_name = $rol_name;
  }

  # Código Rol
  public function setRolCode($rol_code){
    $this->rol_code = $rol_code;
  }
  public function getRolCode() {
    return $this->rol_code;
  }
  # Nombre Rol
  public function setRolName($rol_name){
    $this->rol_name = $rol_name;
  }
  public function getRolName(){
    return $this->rol_name;
  }
  // Metodos de Persistencia a la DB (CRUD)
  // C:(Create) Registrar Rol
  public function create_rol() {
    try {
      $sql = 'INSERT INTO ROLES VALUES (:rolCode,:rolName)';
      $stmt = $this->dbh->prepare($sql);
      $stmt->bindValue('rolCode', $this->getRolCode());
      $stmt->bindValue('rolName', $this->getRolName());
      $stmt->execute();
    } catch (Exception $e) {
      die($e->getMessage());
    }
  }
  // R:(Read) Consultar Roles
    public function read_roles() {
      try {
        $rolList = [];
        $sql = 'SELECT * FROM ROLES';
        $stmt = $this->dbh->query($sql);
       foreach ($stmt->fetchAll() as $rol) {
          $rolObj = new Rol;
          $rolObj->setRolCode($rol['rol_code']);
          $rolObj->setRolName($rol['rol_name']);
          array_push($rolList, $rolObj);
       }
        return $rolList;
      } catch (Exception $e) {
        die($e->getMessage());
      }
      echo"Consultar Roles";
    }
  // R:(Read) Consultar un Rol
    public function getrol_bycode($rol_code) {
      try {
        $sql = 'SELECT * FROM ROLES WHERE rol_code = :rolCode';
        $stmt = $this->dbh->prepare($sql);
        $stmt->bindValue('rolCode', $rol_code);
        $stmt->execute();
        $rolDB = $stmt->fetch();
        $rol = new Rol;
        $rol->setRolCode($rolDB['rol_code']);
        $rol->setRolName($rolDB['rol_name']);
        return $rol;
      } catch (Exception $e) {
        die($e->getMessage());
      }
    }
  // U:(Update) Actualizar Rol
  public function update_rol() {
    try {
      $sql = 'UPDATE ROLES SET 
                rol_code = :rolCode, 
                rol_name = :rolName 
              WHERE rol_code = :rolCode';
      $stmt = $this->dbh->prepare($sql);
      $stmt->bindValue('rolCode', $this->getRolCode());
      $stmt->bindValue('rolName', $this->getRolName());
      $stmt->execute();
    } catch (Exception $e) {
      die($e->getMessage());
    }

  }
  // D:(Delete) Eliminar Rol
  public function delete_rol($rolCode) {
    try {
      $sql = 'DELETE FROM ROLES WHERE rol_code = :rolCode';
      $stmt = $this->dbh->prepare($sql);
      $stmt->bindValue('rolCode', $rolCode);
      $stmt->execute();
    } catch (Exception $e) {
      die($e->getMessage());
    }
  }
}
?>
