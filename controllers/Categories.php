<?php
  require_once "models/Category.php";
	class Categories{
		public function main(){
     header('Location: ?c=Categories&a=getAllCategories');
    }
    // C:(Create) Registrar Categoría
		public function categoryRegister(){
      if ($_SERVER['REQUEST_METHOD'] == 'GET') {
        $categories = new Category;
        $categories = $categories->read_categories();
        require_once "views/categoryRegister.view.php";
      }
      if ($_SERVER['REQUEST_METHOD'] == 'POST') {
       $category = new Category($_POST['category_code'], $_POST['category_name']);  
       $category->create_category();
       header('Location: ?c=Categories&a=getAllCategories');
      }
    }
    // R: (Read). Consultar Categorías
    public function getAllCategories() {
      $categories = new Category;
      $categories = $categories->read_categories();
      require_once "views/getAllCategories.view.php";
    } 
    // Consultar Categoria por Id
    public function getCategoryById() {
      $category = new Category();
      $category = $category->getcategory_bycode($_GET['idCategory']);
      require_once "views/getCategoryById.view.php";
    }
    // U: (Update). Actualizar Categoria
  public function categoryUpdate() {
    // Obtener Categoria por Id
    if ($_SERVER['REQUEST_METHOD'] == 'GET') {
      $category = new Category();
      $category = $category->getcategory_bycode($_GET['idCategory']);
      require_once "views/categoryUpdate.view.php";
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      // Actualizar categoria
      $categoryUpdate = new Category;
      $categoryUpdate->setCategoryCode($_POST['category_code']);
      $categoryUpdate->setCategoryName($_POST['category_name']);
      $categoryUpdate->update_category();
      header("Location: ?c=Categories&a=getAllCategories");
    }
  }
  // D: (Delete). Elimnar Categoria
  public function categoryDelete() {
    $category = new Category;
    $category->delete_category($_GET['idCategory']);
    header("Location: ?c=Categories&a=getAllCategories");
  }
  }
?>
