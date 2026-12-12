<?php
class Category {
  // 1ra Parte: Atributos
  private $dbh;
  private $category_code;
  private $category_name;
// 2da Parte: Sobrecarga Constructores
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
 # Constructor: Objeto 00 parámetros
  public function __construct0(){}

  # Constructor: Objeto 02 parámetros
  public function __construct2($category_code, $category_name){
    $this->category_code = $category_code;
    $this->category_name = $category_name;
  }

  # Código Categoria
  public function setCategoryCode($category_code){
    $this->category_code = $category_code;
  }
  public function getCategoryCode() {
    return $this->category_code;
  }
  # Nombre Categoria
  public function setCategoryName($category_name){
    $this->category_name = $category_name;
  }
  public function getCategoryName(){
    return $this->category_name;
  }
  // Metodos de Persistencia a la DB (CRUD)
  // C:(Create) Registrar Categoria
  public function create_category() {
    try {
      $sql = 'INSERT INTO CATEGORIES VALUES (:categoryCode,:categoryName)';
      $stmt = $this->dbh->prepare($sql);
      $stmt->bindValue('categoryCode', $this->getCategoryCode());
      $stmt->bindValue('categoryName', $this->getCategoryName());
      $stmt->execute();
    } catch (Exception $e) {
      die($e->getMessage());
    }
  }
  // R:(Read) Consultar Categorias
    public function read_categories() {
      try {
        $categoryList = [];
        $sql = 'SELECT * FROM CATEGORIES';
        $stmt = $this->dbh->query($sql);
       foreach ($stmt->fetchAll() as $categoryData) {
          $category = new Category;
          $category->setCategoryCode($categoryData['category_code']);
          $category->setCategoryName($categoryData['category_name']);
          array_push($categoryList,$category);
       }
        return $categoryList;
      } catch (Exception $e) {
        die($e->getMessage());
    }
  }
   // Consulatr Categoria por Id
   public function getcategory_bycode ($category_code) {
    try {
      $sql = 'SELECT * FROM CATEGORIES WHERE category_code = :categoryCode';
      $stmt = $this->dbh->prepare($sql);
      $stmt->bindValue('categoryCode',$category_code);
      $stmt->execute();
      $categoryDB = $stmt->fetch();
      $category = new Category(
        $categoryDB['category_code'],
        $categoryDB['category_name']
      );
      return $category;
    }catch (Exception $e) {
      die($e->getMessage());
    }
   }
  // U: (Update). Actualizar Categoria
  public function update_category() {
      try{
        $sql = 'UPDATE CATEGORIES SET category_name = :categoryName WHERE category_code = :categoryCode';
        $stmt = $this->dbh->prepare($sql);
        $stmt->bindValue('categoryCode', $this->getCategoryCode());
        $stmt->bindValue('categoryName', $this->getCategoryName());
        $stmt->execute();
      }catch (Exception $e) {
        die($e->getMessage());
      }
    }
  // D: (Delete). Elimnar Categoria
  public function delete_category($category_code) {
    try{
      $sql = 'DELETE FROM CATEGORIES WHERE category_code = :categoryCode';
      $stmt = $this->dbh->prepare($sql);
      $stmt->bindValue('categoryCode', $category_code);
      $stmt->execute();
    }catch (Exception $e) {
      die($e->getMessage());
    }
  }
  }
?>


