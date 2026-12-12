<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <a href="?">Home</a>
  <h1>Products</h1>
  <form action="" method="POST">
    <input type="hidden" id="product_code" name="product_code" value="<?php echo $product->getProductCode(); ?>">
   <label for ="category_code">Categoria</label>
   <select id="category_code" name="category_code">
     <?php foreach ($categories as $category): ?>
      <option value="<?php echo $category->getCategoryCode(); ?>" <?php echo ($category->getCategoryCode() == $product->getCategoryCode()) ? 'selected' : ''; ?>>
         <?php echo $category->getCategoryName(); ?>
      </option>  
     <?php endforeach; ?>
   </select>
   <label for="product_name">Nombre producto</label>
   <input type="text" id="product_name" name="product_name" value="<?php echo $product->getProductName(); ?>">  
   <input type="submit" value="Guardar">
  </form>
</body>
</html>
