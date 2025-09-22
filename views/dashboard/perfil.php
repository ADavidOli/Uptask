<?php include_once __DIR__ . '/header-dashboard.php';?>
<div class="contenedor-sm">
    <?php include_once __DIR__ . '/../templates/alertas.php'?>
    <h4> Aqui puedes editar tus datos</h4>
    <a href="/cambiar-password" class="enlace">Cambiar Password</a>
    <form class="formulario" action="/perfil" method="POST">
        <div class="campo">
            <label for="nombre">Nombre</label>
            <input 
                type="text"
                value="<?php echo $usuario->nombre?>"
                name="nombre"
                placeholder="tu nuevo nombre"
                />
        </div>
           <div class="campo">
            <label for="email">email</label>
            <input 
                type="email"
                value="<?php echo $usuario->email?>"
                name="email"
                placeholder="tu email"
                />
        </div>
        <input type="submit" value="guardar cambios">
    </form>
</div>
<?php include_once __DIR__ . '/footer-dashboard.php';?>
