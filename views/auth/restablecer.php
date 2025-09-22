<div class="contenedor restablecer">
    <!-- así evitamos repetir codigo -->
<?php include_once __DIR__ . '/../templates/nombre-citio.php'?>
    <div class="contenedor-sm">
        <p class="descripcion-pagina">coloca tu nuevo password</p>
<?php include_once __DIR__ . '/../templates/alertas.php'?>
    <?php if($mostrar):?>
        <form class="formulario" method="POST">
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
            <input type="submit" class="boton" value="Guardar Password">
        </form>
        <?php endif;?>
        <div class="acciones">
            <a href="/crear">¿Aun no tienes una cuenta? obtener una</a>
            <a href="/olvide">¿olvidaste tu password?</a>
        </div>
    </div>
</div>