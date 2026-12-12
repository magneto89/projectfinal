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
    <div>
      <label for="category_code">Categoria</label>
      <select name="category_code">
        <option value="" selected="" disabled="">Seleccione una opción</option>
        <?php foreach ($categories as $category) : ?>
          <option value="<?php echo $category->getCategoryCode() ?>"><?php echo $category->getCategoryName() ?></option>
        <?php endforeach; ?>
      </select>
  </div>
      <label for="product_name">Nombre del Producto</label>
      <input type="text" id="product_name" name="product_name" placeholder="Nombre del Producto">
    </div>
    <div>
      <label for="product_code">Codigo del Producto</label>
      <input type="text" id="product_code" name="product_code" placeholder="Codigo del Producto">
    </div>
    <div>
    <input type="submit" value="Guardar">
  </form>
</body>
</html>

