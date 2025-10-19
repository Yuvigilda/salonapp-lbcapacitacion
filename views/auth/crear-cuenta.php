<h1 class="nombre-pagina">Crear Cuenta</h1>
<p class="descripcion-pagina">Llena el formulario para crear una cuenta</p>

<?php
include_once __DIR__ . '/../templates/alertas.php';
?>

<form action="/crear-cuenta" method="POST" class="formulario">
    <div class="campo">
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" placeholder="Tu nombre" value="<?php echo s($usuario->nombre);?>">
    </div>
      <div class="campo">
        <label for="apellido">Apellidos:</label>
        <input type="text" id="apellido" name="apellido" placeholder="Tus apellidos" value="<?php echo s($usuario->apellido);?>">
    </div>
      <div class="campo">
        <label for="telefono">Telefono:</label>
        <input type="tel" id="telefono" name="telefono" placeholder="Tu telefono" value="<?php echo s($usuario->telefono);?>">
    </div>
      <div class="campo">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" placeholder="Tu correo" value="<?php echo s($usuario->email);?>">
    </div>
      <div class="campo">
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" placeholder="Tu contraseña">
    </div>
    <input type="submit" value="Crear cuenta" class="boton"> 

</form>
<div class="acciones">
    <a href="/">¿Ya tienes una cuenta? Iniciar sesión</a>
    <a href="/olvide">¿Olvidaste tu contraseña?</a>
</div>