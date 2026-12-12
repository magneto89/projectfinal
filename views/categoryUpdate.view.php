<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <a href="?">Home</a>
  <h1>Categories</h1>
  <form action="" method="POST">
  <input type="hidden" id="category_code" name="category_code" value=<?php echo $category->getCategoryCode(); ?>">
   <label for="category_name">Nombre categoria</label>
   <input type="text" id="category_name" name="category_name" value="<?php echo $category->getCategoryName(); ?>">
   <input type="submit" value="Guardar">
  </form>
</body>
</html>
