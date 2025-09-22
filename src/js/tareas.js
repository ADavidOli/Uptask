// todo lo que este dentro de esta funcion se protege
// IIFE
// se hace para que no se mezclen las variables en archivos.

(function(){


    obtenerTareas();
    // para manejar el virtual DOM creamos una variable global
    let tareas = [];
    let filtradas = [];

    //boton para mostrar el modal
    const nuevaTareaBtn = document.querySelector('#agregar-tarea');
    nuevaTareaBtn.addEventListener('click', function(){
        mostrarFormulario();
    });

    // filtros de busqueda.
    const filtros = document.querySelectorAll('#filtros input[type="radio"]');
    // como es un queryselectorAll se ocupa un foreach para poder asignar un evento.
    filtros.forEach(filtro=>{
        filtro.addEventListener('input',filtrarTareas);
    })

    function filtrarTareas(e){
        const valor = e.target.value;
        if(valor !== ''){
            // arreglo para filtrar.
            filtradas = tareas.filter(tarea=> tarea.estado === valor)
        }else{
            filtradas = [];
        }
        mostrarTareas();
    }

    async function obtenerTareas() {
        try {
            const id = obtenerDatosUrl();
            const url = `/api/tareas?url=${id}`;
            const respuesta = await fetch(url);
            const resultado = await respuesta.json();

            tareas = resultado.tareas;
            
            mostrarTareas()

        } catch (error) {
            console.log(error);
        }
    }


        function mostrarFormulario(editar = false, tarea={}){
        // general la modal
        const modal = document.createElement('DIV');
        modal.classList.add('modal');
        modal.innerHTML = `
            <form class="formulario nueva-tarea">
                <legend>${editar ? 'editar tarea':'añade una nueva tarea'}</legend>
                <div class="campo">
                    <label>tarea</label>
                    <input
                        type="text"
                        name="tarea"
                        placeholder="${tarea.nombre ? 'Edita la tarea' : 'añade una tarea al proyecto actual' }"
                        id="tarea"
                        value = "${tarea.nombre ? tarea.nombre : '' }"
                    ></input>
                </div> 
                <div class="opciones">
                    <input
                        type="submit"
                        class="submit-nueva-tarea"
                        value="${tarea.nombre ? 'actualizar' : 'añadir'}"
                    ></input>
                    <button
                        type="button"
                        class="cerrar-modal"
                    >Cancelar</button>
                </div>
            </form>
        `; 

        setTimeout(() => {
            const formulario = document.querySelector('.formulario');
            formulario.classList.add('animar');
        }, 0);

        //para saber que tecla se presiono.
        function tecla(e) {
            if (e.key === 'Escape') {
                cerrarModal();
            }
        }
          document.addEventListener('keydown', tecla);

        // al ser una ventana modal con html puedes agregarle eventos.
        modal.addEventListener('click', function(e){
            e.preventDefault();
            if(e.target.classList.contains('cerrar-modal')
            || e.target.classList.contains('modal')){
                cerrarModal();
            }
            if(e.target.classList.contains('submit-nueva-tarea')){
                   const nombreTarea = document.querySelector('#tarea').value.trim();
                     if(nombreTarea === ''){
                        // mostrar alerta de error
                        mostrarAlerta('nombre de la tarea es obligatorio', 'error', document.querySelector('.formulario legend'));
                        return;
                    }

                    if(editar){
                        tarea.nombre = nombreTarea;
                        actualizarTarea(tarea);
                    }else{
                        agregarTarea(nombreTarea);
                    }
            }
            
        });
            document.querySelector('.dashboard').appendChild(modal);
            // funcion para cerrar modal.
            function cerrarModal(){
                    const formulario = document.querySelector('.formulario');
                    // si existe un formulario, le añadimos la clase de cerrar. 
                    if (formulario) formulario.classList.add('cerrar');
                    // quitar listener para que no quede activo y no marque error de null
                        document.removeEventListener('keydown', tecla);
                       setTimeout(() => {
                            modal.remove();
                        }, 1000);
                        return;
                    
            }
        }
        function mostrarAlerta(mensaje, tipo, referencia) {
              // prevenir que aparezcan más alertas.
            const alertaPrevia = document.querySelector('.alerta');
            if(alertaPrevia){
                alertaPrevia.remove();
            }
            
            const alerta = document.createElement('DIV');
            alerta.classList.add('alerta', tipo);
            alerta.textContent = mensaje;
            // inserta la alerta antes de cualquier nodo (elemento)
            referencia.parentElement.insertBefore(alerta, referencia.nextElementSibling);
            
            //eliminar la alerta
            setTimeout(() => {
                alerta.remove();
            }, 4000);
        
        }
         
        // consultar el servidor para agregar una nueva tarea. API
        async function  agregarTarea(tarea) {
            // siempre que quieres enviar datos con js se hace por formdata.
            const datos = new FormData();
            datos.append('nombre', tarea);
            datos.append('proyectoId', obtenerDatosUrl());            
            try {
                const url = 'http://localhost:3000/api/tarea';
                const respuesta = await fetch(url, {
                    method: 'POST',
                    body: datos

                });

                const resultado = await respuesta.json();
                // mostrar mensaje de error al caer en la validacion
                // mostrarAlerta(resultado.mensaje, resultado.tipo , document.querySelector('.formulario legend'));
                
                if(resultado.tipo === 'exito'){

                    swal.fire( 
                         'Hecho!',
                         resultado.mensaje,
                         'success');
                    const modal = document.querySelector('.modal');
                     if(modal){
                        modal.remove();
                     }
                    //agregamo el objeto de tareas a la global
                    const tareaObj ={
                        id: String(resultado.id),
                        nombre: tarea,
                        estado: "0",
                        proyectoId: resultado.proyectoId
                    };
                    tareas = [...tareas, tareaObj];
                    mostrarTareas();
                }
            } catch (error) {
                console.log(error);
            }
        }

        // boton de cambiar estado de tarea.
        function cambiarEstadoTarea(tarea){
            const nuevoEstado = tarea.estado === "1" ?"0" :"1";
            tarea.estado = nuevoEstado;
            actualizarTarea(tarea);
        }
        // actualizar estado de la tarea.
       async function actualizarTarea(tarea){
            // primero obtenemos los datos con distructoring.
            const {estado, id, nombre, proyectoId} = tarea;
          
            // agregamos al API con formdata.
            const datos = new FormData();
            // construimos nuestra peticion.
            datos.append('id',id);
            datos.append('nombre',nombre);
            datos.append('estado',estado);
            datos.append('proyectoId',obtenerDatosUrl());

            try {
                const url = 'http://localhost:3000/api/tarea/actualizar';
                const respuesta = await fetch(url,{
                  method: 'POST',
                  body: datos,
                });
                const resultado = await respuesta.json();
                if(resultado.respuesta.tipo === 'exito'){
                    swal.fire( 
                        'Hecho!',
                        resultado.respuesta.mensaje,
                        'success');
                    const modal = document.querySelector('.modal');
                    if(modal){
                        modal.remove();
                    }
                 
                        //  actualizar el VIRTUAL DOM con el cliente.
                        tareas = tareas.map(tareaMemoria=>{
                            if(tareaMemoria.id === id){
                                //le asignamos al estado de la memoria el estado actualizado
                                tareaMemoria.estado = estado;
                                tareaMemoria.nombre = nombre;
                            }
                            return tareaMemoria;
                        });
                        mostrarTareas();
                    }
            } catch (error) {
                console.log(error);
            }
        }
        function mostrarTareas(){
            // para manejar el virtual dom tenemos que limpiar las tareas
            limpiarTareas();
            totalPendientes();
            totalcompletas();
            const arrayTareas = filtradas.length ? filtradas : tareas;


            // conocer la extension de las tareas, si no hay tareas, mandar un mensaje de no hay
            if(arrayTareas.length === 0){
                const contenedor = document.querySelector('#listado-tareas');
                const textoNoTareas = document.createElement('LI');
                textoNoTareas.textContent = 'No hay tareas';
                textoNoTareas.classList.add('no-tareas');
                contenedor.appendChild(textoNoTareas);
                return; 
            }
            // creamos diccionario de estados.
            const estados ={
                0: 'Pendiente',
                1: 'Completa'
            };

            // empezar a iterar cada una de las tareas.
            arrayTareas.forEach(tarea => {
                // id de la tarea
                const contenedorTarea = document.createElement('LI');
                contenedorTarea.dataset.tareaId = tarea.id;
                contenedorTarea.classList.add('tarea');
                // nombres de la tarea
                const nombreTarea = document.createElement('P');
                nombreTarea.textContent = tarea.nombre;

                // div de opciones
                const opcionesDiv = document.createElement('DIV');
                opcionesDiv.classList.add('opciones');
                // botones de estado
                const btnEstadoTarea = document.createElement('BUTTON');
                btnEstadoTarea.classList.add('estado-tarea');
                btnEstadoTarea.classList.add(`${estados[tarea.estado].toLowerCase()}`);
                btnEstadoTarea.dataset.estadoTarea = tarea.estado;
                btnEstadoTarea.textContent = estados[tarea.estado];
                // cambiar el esatdo de la tarea
                btnEstadoTarea.ondblclick = function(){
                    cambiarEstadoTarea({...tarea});//saca un objeto en memoria
                }
                //boton de actualizar
                const btnActualizarTarea = document.createElement('BUTTON');
                btnActualizarTarea.classList.add('actualizar-tarea');
                btnActualizarTarea.textContent = 'Actualizar';
                btnActualizarTarea.ondblclick = function(){
                    mostrarFormulario(true, {...tarea});
                }
                //boton de eliminar.
                const btnEliminarTarea = document.createElement('BUTTON');
                btnEliminarTarea.classList.add('eliminar-tarea');
                btnEliminarTarea.dataset.idTarea = tarea.id;
                btnEliminarTarea.textContent = 'Eliminar';
                // agrear accion de eliminar
                btnEliminarTarea.ondblclick = function(){
                    confirmarEliminacion({...tarea});//se le va a pasar el objeto en copia 
                }

                // agregar a la pantalla.
                opcionesDiv.appendChild(btnEstadoTarea);
                opcionesDiv.appendChild(btnActualizarTarea);
                opcionesDiv.appendChild(btnEliminarTarea);

                contenedorTarea.appendChild(nombreTarea); 
                contenedorTarea.appendChild(opcionesDiv);
                
                // agregamos al elemento ya creado en nuestro HTML
                const listadoTarea = document.querySelector('#listado-tareas');
                listadoTarea.appendChild(contenedorTarea);


            });

        }
        //obtener datos de una URL(utilizando el search) 
        function obtenerDatosUrl(){
              // primero cachamos lo que tenemos despues de un search o en la location del window
            const url = new URLSearchParams(window.location.search);
            // segundo manejamos el objeto de todo lo que tengamos en la url
            const proyecto = Object.fromEntries(url.entries());
            // tercero comprobamos y manejamos con notacion por punto porque se hace un OBJETO.
            // de acuerdo a los parametros de la url
            return proyecto.url;
        }
        function totalPendientes(){
            // ayuda al filtro.
            const totalPendientes = tareas.filter(tarea => tarea.estado === "0");
            const pendientesRadio = document.querySelector('#pendientes');
            if(totalPendientes.length === 0){
                pendientesRadio.disabled = true;
            }else{
                pendientesRadio.disabled = false;
            }
        }
          function totalcompletas(){
            // ayuda al filtro.
            const totalcompletas = tareas.filter(tarea => tarea.estado === "1");
            const completasRadio = document.querySelector('#completadas');
            if(totalcompletas.length === 0){
                completasRadio.disabled = true;
            }else{
                completasRadio.disabled = false;
            }
        }

        function limpiarTareas() {
            const listadoTareas = document.querySelector('#listado-tareas');
            while(listadoTareas.firstChild){
                listadoTareas.removeChild(listadoTareas.firstChild);
            }
        }
        function confirmarEliminacion(tarea){
        Swal.fire({
            title: "¿Eliminar Tarea?",
            icon: "question",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            cancelButtonText: "No", 
            confirmButtonText: "sí, eliminar"
        }).then((result) => {
            if (result.isConfirmed) {
                eliminarTarea(tarea);
              
                }
            });
        }

        async function eliminarTarea(tarea){
            // instanciamos la tarea.
            const {estado, id, nombre, proyectoId} = tarea;
            // iniciamos el formdata
            const datos = new FormData();
            // instanciamos nuestro objeto.
            datos.append('id',id);
            datos.append('nombre',nombre);
            datos.append('estado',estado);
            datos.append('proyectoId',obtenerDatosUrl());
            try {
                // verificamos la conexion con fetch
                const url = 'http://localhost:3000/api/tarea/eliminar';
                const respuesta = await fetch(url,{
                    // como es un metodo post desde el servidor, recibe un objeto de configuracion.
                    method: 'POST',
                    body: datos,
                });
                // resultado recibe la respuesta que se envio del lado servidor en formato json
                const resultado = await respuesta.json();
                // manejamos el arreglo que nos mando el servidor.
                if(resultado.resultado){
                    // mostradmos una alerta.
                    // *esto es nuestro metodo* mostrarAlerta(
                    //     resultado.mensaje, 
                    //     resultado.tipo, 
                    //     document.querySelector('.contenedor-nueva-tarea'),
                    // );
                    // con swel alert es.

                    swal.fire('ELiminado!', resultado.mensaje, 'success');


                    // así sacariamos del virtual DOM
                    //filter el metodo array de js, es decir, saca un elemento que cumpla con la condicion.
                    tareas = tareas.filter(tareaMemoria=>tareaMemoria.id !== tarea.id);
                    // volvemos a mostrar tareas.
                    mostrarTareas();
                }

            } catch (error) {
                console.log(error)
            }
        }
     
})();