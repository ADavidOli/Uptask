<aside class="sidebar">
    <div class="contenedor-sidebar">
        <h2>UpTask</h2>
           <div class="cerrar-menu">
            <img id="cerrar-menu" src="build/img/cerrar.svg" alt="imagen cerrar-menu">
          </div>
    </div>

        <nav class="sidebar-nav">
            <a class="<?php echo ($titulo === 'proyectos')? 'activo' : ''; ?>" href="/dashboard">Proyectos</a>
            <a class="<?php echo ($titulo === 'crear')? 'activo' : ''; ?>" href="/crear-proyectos">Crear Proyectos</a>
            <a class="<?php echo ($titulo === 'perfil')? 'activo' : ''; ?>" href="/perfil">Perfil</a>
        </nav>

        <div class="cerrar-sesion-mobile">
            <a href="/logout" class="cerrar-sesion">cerrar sesion</a>
        </div>
</aside>