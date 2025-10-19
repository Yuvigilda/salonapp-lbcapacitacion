<h1 class="nombre-pagina">Login</h1>
<p class="descripcion-pagina">Inicia sesion con tus datos</p>

<?php
include_once __DIR__ . '/../templates/alertas.php'
?>

<form action="/" method="POST" class="formulario" novalidate>
    <div class="campo">
        <label for="email">Email:</label>
        <input type="email" id="emai" placeholder="Tu correo" name="email" value="<?php echo s($auth->email); ?>">
    </div>
     <div class="campo">
        <label for="password">Contraseña:</label>
        <input type="password" id="password" placeholder="Tu password" name="password">
    </div>
    <input type="submit" class="boton" value="Iniciar Sesión">

</form>
<div class="acciones">
    <a href="/crear-cuenta">Aun no tienes una cuena? Crear una?</a>
    <a href="/olvide">¿Olvidaste tu contraseña?</a>
</div>