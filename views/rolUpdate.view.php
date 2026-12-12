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
  <form action="" method="POST">
   <label for="nameRol">Nombre Rol</label>
   <input type="text" id="rol_name" name="rol_name" value="<?php echo $rol->getRolName(); ?>">
   <input type="hidden" id="rol_code" name="rol_code" value="<?php echo $rol->getRolCode(); ?>">  
   <input type="submit" value="Enviar">
  </form>
</body>
</html>
