<h1 class="nombre-pagina">Recuperar password</h1>
<p class="descripcion-pagina">Coloca tu nuevo password a continuación </p>

<?php
include_once __DIR__ . '/../templates/alertas.php';

if ($error) return;
?>


<form class="formulario" method="POST">
    <div class="campo">
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" placeholder="Tu nuevo password">
    </div>
    <input type="submit" class="boton" value="Guardar Password">
</form>

<div class="acciones">
    <a href="/crear-cuenta">¿Aun no tienes una cuena? Crear una?</a>
    <a href="/">Ya tienes una cuenta? Iniciar Sesión</a>
</div>