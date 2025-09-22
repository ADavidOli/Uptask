<div class="contenedor olvide">
    <!-- así evitamos repetir codigo -->
<?php include_once __DIR__ . '/../templates/nombre-citio.php'?>
    <div class="contenedor-sm">
        <p class="descripcion-pagina">Recupera tu password</p>
        <?php include_once __DIR__ . '/../templates/alertas.php'?>
        <form class="formulario" method="POST" action="/olvide">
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
            <input type="submit" class="boton" value="Iniciar sesion">
        </form>

        <div class="acciones">
            <a href="/crear">¿ya tienes una cuenta? inicia sesion</a>
        </div>
    </div>
</div>