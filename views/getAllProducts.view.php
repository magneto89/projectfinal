<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>

<body>
  <a href="?">Home</a>
  <h1>Productos</h1>
  <table border="1">
    <thead>
      <th>Codigo</th>
      <th>Nombre</th>
      <th>Categoria</th>
      <th>Acciones</th>
    </thead>
    <tbody>
      <?php foreach ($products as $product) : ?>
        <tr>
          <td><?php echo $product->getProductCode(); ?></td>
          <td><?php echo $product->getProductName(); ?></td>
          <td><?php echo $product->getCategoryCode(); ?></td>
          <td>
            <a href="?c=Products&a=getProductById&idProduct=<?php echo $product->getProductCode(); ?>">Consultar</a>
            <a href="?c=Products&a=productUpdate&idProduct=<?php echo $product->getProductCode(); ?>">Actualizar</a>
            <a href="?c=Products&a=productDelete&idProduct=<?php echo $product->getProductCode(); ?>">Eliminar</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>
        