<?php
  require_once "models/Category.php";
  require_once "models/Product.php";
	class Products{
		public function main(){}
    // C:(Create) Registrar Producto
		public function productRegister(){
      if ($_SERVER['REQUEST_METHOD'] == 'GET') {
        $categories = new Category;
        $categories = $categories->read_categories();
        require_once "views/productRegister.view.php";
      }
      if ($_SERVER['REQUEST_METHOD'] == 'POST') {
       $product = new Product($_POST['category_code'], $_POST['product_code'],$_POST['product_name']);  
       $product->create_product();
       header('Location: ?c=products&a=getAllProducts');
      }
    }
    // R:(Read) Consultar Productos
    public function getAllProducts(){
      $products = new Product;
      $products = $products->read_products();
      require_once "views/getAllProducts.view.php";
    }
    // Consulatr Producto por Id
    public function getProductById(){
      $product = new Product();
      $product = $product->getproduct_bycode($_GET['idProduct']);
      require_once "views/getProductById.view.php";
    }
    // U: (Update). Actualizar Producto
  public function productUpdate() {
    if ($_SERVER['REQUEST_METHOD'] == 'GET') {
      $product = new Product ();
      $product = $product->getproduct_bycode($_GET['idProduct']);
       // cargar todas las categorias para el despegable
       $categories = new Category();
       $categories = $categories->read_categories();
      require_once "views/productUpdate.view.php";
    }
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $productUpdate = new Product();
      $productUpdate->setProductCode($_POST['product_code']);
      $productUpdate->setCategoryCode($_POST['category_code']);
      $productUpdate->setProductName($_POST['product_name']);
      $productUpdate->update_product();
      header("Location: ?c=Products&a=getAllProducts");
    }
  }
  // D: (Delete). Elimnar Producto
  public function productDelete() {
    $product = new Product;
    $product->delete_product($_GET['idProduct']);
    header("Location: ?c=Products&a=getAllProducts");
  }
  }
?>
