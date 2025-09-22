<?php include_once __DIR__ . '/header-dashboard.php';?>
<div class="contenedor-sm">
    <?php include_once __DIR__ . '/../templates/alertas.php'?>
    <a href="/perfil" class="enlace">Volver al perfil</a>
    <form class="formulario" action="/cambiar-password" method="POST">
        <div class="campo">
            <label for="password">escribe tu password</label>
            <input 
                type="password"
                name="passwordActual"
                placeholder="tu password actual"
                />
        </div>
           <div class="campo">
            <label for="email">escribe tu nuevo password</label>
            <input 
                type="password"
                name="passwordNuevo"
                placeholder="tu password nuevo"
                />
        </div>
        <input type="submit" value="guardar cambios">
    </form>
</div>
<?php include_once __DIR__ . '/footer-dashboard.php';?>
