<div class="contenedor crear">
    <?php include_once __DIR__ . '/../templates/nombre-citio.php'?>
    <div class="contenedor-sm">
        <p class="descripcion-pagina">Crea tu cuenta con uptask</p>
        <?php include_once __DIR__ . '/../templates/alertas.php'?>

        <form class="formulario" method="POST" action="/crear">
            
            <div class="campo">
                <label for="nombre">nombre </label>
                <input 
                    type="text"
                    id="nombre"
                    placeholder="coloca tu nombre"
                    name="nombre"
                    value="<?php echo $usuario->nombre?>"
                    >
            </div>
            <div class="campo">
                <label for="email">Email </label>
                <input 
                    type="email"
                    id="email"
                    placeholder="tu email"
                    name="email"
                    value="<?php echo $usuario->email?>"
                    >
            </div>
            <div class="campo">
                <label for="password">Password</label>
                <input 
                    type="password"
                    id="password"
                    placeholder="coloca tu password"
                    name="password"
                    value=""
                    >
            </div>
            <div class="campo">
                <label for="password2">repite tu password</label>
                <input 
                    type="password"
                    id="password"
                    placeholder="repite tu password"
                    name="password2"
                    value=""
                    >
            </div>
            <input type="submit" class="boton" value="Iniciar sesion">
        </form>

        <div class="acciones">
            <a href="/">¿ya tienes cuenta? iniciar sesion</a>
            <a href="/olvide">¿olvidaste tu password?</a>
        </div>
    </div>
</div>