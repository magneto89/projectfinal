<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <a href="?">Home</a>
  <h1>Usuarios</h1>
  <form action="" method="POST">
     <input type="hidden" name="user_code" value="<?php echo $user->getUserCode(); ?>">
     <label for="rol_code">Rol</label>
   <select id="rol_code" name="rol_code" required>
      <?php foreach ($roles as $rol): ?>
        <option value="<?php echo $rol->getRolCode(); ?>" <?php echo ($rol->getRolCode() == $user->getRol()->getRolCode()) ? 'selected' : ''; ?>>
          <?php echo $rol->getRolName(); ?>
        </option>
      <?php endforeach; ?>
    </select>
   <label for="user_name">Nombres</label>
   <input type="text" id="user_name" name="user_name" value="<?php echo $user->getUserName(); ?>">
   <label for="user_lastname">Apellidos</label>
   <input type="text" id="user_lastname" name="user_lastname" value="<?php echo $user->getUserLastName(); ?>"> 
   <label for="user_id">Identificacion</label>
   <input type="text" id="user_id" name="user_id" value="<?php echo $user->getUserId(); ?>">  
   <label for="user_email">Correo electronico</label>
   <input type="email" id="user_email" name="user_email" value="<?php echo $user->getUserEmail(); ?>">  
   <label for="user_pass">Contraseña</label>
   <input type="password" id="user_pass" name="user_pass" value="<?php echo $user->getUserPass(); ?>">  
   <label for="user_state">Estado</label>
   <select id="user_state"  name="user_state">
      <option value="1" <?php echo ($user->getUserState() ==1) ? 'selected' : '';?>>Activo</option>
      <option value="0" <?php echo ($user->getUserState() ==0) ? 'selected' : '';?>>Inactivo</option>
      </select>
   <input type="submit" value="Actualizar">
  </form>
</body>
</html>
