<div class="contenedor login">
    <!-- así evitamos repetir codigo -->
<?php include_once __DIR__ . '/../templates/nombre-citio.php'?>
    <div class="contenedor-sm">
        <p class="descripcion-pagina">Iniciar sesion</p>
<?php include_once __DIR__ . '/../templates/alertas.php'?>

        <form class="formulario" method="POST" action="/">
            <div class="campo">
                <label for="email">Email</label>
                <input 
                    type="email"
                    id="email"
                    placeholder="tu email"
                    name="email"
                    value=""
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
            <input type="submit" class="boton" value="Iniciar sesion">
        </form>

        <div class="acciones">
            <a href="/crear">¿Aun no tienes una cuenta? obtener una</a>
            <a href="/olvide">¿olvidaste tu password?</a>
        </div>
    </div>
</div>