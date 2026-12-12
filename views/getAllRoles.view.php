<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <a href="?">Home</a>
  <h1>Roles</h1>
  <table border="1">
    <thead>
        <th>Codigo</th>
        <th>Nombre</th>
        <th>Acciones</th>
    </thead>
    <tbody>
      <?php foreach ($roles as $rol): ?>
        <tr>
          <td><?php echo $rol->getRolCode(); ?></td>
          <td><?php echo $rol->getRolName(); ?></td>
          <td>
            <a href="?c=Roles&a=getRolById&idRol=<?php echo $rol->getRolCode(); ?>">Consultar</a>
            <a href="?c=Roles&a=rolUpdate&idRol=<?php echo $rol->getRolCode(); ?>">Actualizar</a>
            <a href="?c=Roles&a=rolDelete&idRol=<?php echo $rol->getRolCode(); ?>">Eliminar</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>
