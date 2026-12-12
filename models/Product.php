<?php
class Product {
  // 1ra Parte: Atributos
  private $dbh;
  private $category_code;
  private $product_code;
  private $product_name;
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
  # Constructor: Objeto 03 parámetros. 
  public function __construct3($category_code,$product_code, $product_name) {
    $this->category_code = $category_code;
    $this->product_code = $product_code;
    $this->product_name = $product_name;
  }
  // 3ra Parte: Setter y Getters
  # Codigo Categoria
  public function setCategoryCode($category_code) {
   $this->category_code = $category_code;
  }
  public function getCategoryCode() {
    return $this->category_code;
  }
  # Código Producto
  public function setProductCode($product_code) {
    $this->product_code = $product_code;
  }
  public function getProductCode() {
    return $this->product_code;
  }
  # Nombre Producto
  public function setProductName($product_name) {
    $this->product_name = $product_name;
  }
  public function getProductName() {
    return $this->product_name;
  }
  // 4ta Parte: Métodos de Persistencia a la DB (CRUD)

  // C: (Create). Registrar Producto
  public function create_product() {
    try {
      $sql = 'INSERT INTO PRODUCTS VALUES (
                :categoryCode,
                :productCode,
                :productName
              )';
      $stmt = $this->dbh->prepare($sql);
      $stmt->bindvalue('categoryCode', $this->getCategoryCode());
      $stmt->bindValue('productCode', $this->getProductCode());
      $stmt->bindValue('productName', $this->getProductName());
      $stmt->execute();
    } catch (Exception $e) {
      die($e->getMessage());
    }
  }
  // R: (Read). Consultar Productos
  public function read_products() {
    try {
      $productList = [];
      $sql = 'SELECT * FROM PRODUCTS';
      $stmt = $this->dbh->query($sql);
      foreach ($stmt->fetchAll() as $product) {
        $product = new Product(
        $product['category_code'],
        $product['product_code'],
        $product['product_name']
        );
        array_push($productList, $product);
      }
      return $productList;
    } catch (Exception $e) {
      die($e->getMessage());
    }
  }
  //Obtener Producto por Id
  public function getproduct_bycode($productCode){
    try{
      $sql = 'SELECT * FROM PRODUCTS WHERE product_code = :productCode';
      $stmt = $this->dbh->prepare($sql);
      $stmt->bindValue('productCode', $productCode);
      $stmt->execute();
      $productDb = $stmt->fetch();
      $product = new Product;
      $product->setProductCode($productDb['product_code']);
      $product->setProductName($productDb['product_name']);
      return $product;
    } catch (Exception $e) {
       die($e->getMessage());
    }
  }
    //U: (Update)
  public function update_product(){
    try{
      $sql = 'UPDATE PRODUCTS SET 
                 category_code = :categoryCode,
                 product_name = :productName 
               WHERE product_code = :productCode';
      $stmt = $this->dbh->prepare($sql);
      $stmt->bindValue('productCode', $this->getProductCode());
      $stmt->bindValue('categoryCode',$this->getCategoryCode());
      $stmt->bindValue('productName', $this->getProductName());
      $stmt->execute();
    } catch (Exception $e) {
       die($e->getMessage());
    }
  }

  //D: (Delete)
  public function delete_product ($productCode){
    try{
      $sql = 'DELETE FROM PRODUCTS WHERE product_code = :productCode';
      $stmt = $this->dbh->prepare($sql);
      $stmt->bindValue('productCode', $productCode);
      $stmt->execute();
    }
    catch (Exception $e) {
       die($e->getMessage());
    }
  }
}
?>


