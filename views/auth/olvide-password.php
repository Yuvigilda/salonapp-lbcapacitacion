<h1 class="nombre-pagina">Olvdé password</h1>
<p class="descripcion-pagina">Reestablece tu passeord escribiendo tu email a continuación</p>

<?php

include_once __DIR__ . '/../templates/alertas.php';

?>

<form action="/olvide" class="formulario" method="POST">
    <div class="campo">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" placeholder="Tu email">
    </div>
    <input class="boton" type="submit" value="Enviar instrucciones">
</form>

<div class="acciones">
    <a href="/crear-cuenta">¿Aun no tienes una cuena? Crear una?</a>
    <a href="/">Ya tienes una cuenta? Iniciar Sesión</a>
</div>