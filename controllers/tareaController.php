<?php
namespace Controllers;

use Model\proyecto;
use Model\tareas;

class tareaController{

    public static function index(){
        session_start();
        isAuth();

        $tokenid = $_GET['url'];
        if(!$tokenid){
            header('Location: /dashboard');
        }
        $proyecto = proyecto::where('url', $tokenid);

        if(!$proyecto || $proyecto->propietarioId !== $_SESSION['id']){
            header('Location: /404');
        }
        // mandamos a traer nuestras tareas.
        $tareas = tareas::belongsTo('proyectoId',$proyecto->id);
        echo json_encode(['tareas'=>$tareas]);
    }  
    public static function crear(){
        if($_SERVER['REQUEST_METHOD']==='POST'){
            // así mandamos a llamar el proyecto de acuerdo al id del usuario
            session_start();
            $proyectoId = $_POST['proyectoId'];
            $proyecto = proyecto::where('url', $proyectoId);
            
            // si no hay un proyecto.
            if(!$proyecto || $proyecto->propietarioId !== $_SESSION['id']){
                $respuesta =[
                    'tipo'=>'error',
                    'mensaje'=>'hubo un error al agregar la tarea'
                ];
                
                echo json_encode($respuesta);
                return;
            }
            // instanciamos y mandamos a guardar.
            $tarea = new tareas($_POST); 
            $tarea->proyectoId = $proyecto->id;
            $resultado = $tarea->guardar();

            $respuesta =[
                'tipo'=>'exito',
                'id'=> $resultado['id'],
                'mensaje'=>'Tarea creada correctamente',
                'proyectoId' =>$proyecto->id,
            ];

                // así retornamos datos de forma json a nuestra API
            echo json_encode($respuesta);
            

        }      
    }  

    public static function actualizar(){

         if($_SERVER['REQUEST_METHOD']==='POST'){
            session_start();
            isAuth();
            // VALIDAMOS que el proyecto exista
            $proyecto = proyecto::where('url',$_POST['proyectoId']);
              if(!$proyecto || $proyecto->propietarioId !== $_SESSION['id']){
                $respuesta =[
                    'tipo'=>'error',
                    'mensaje'=>'hubo un error al actualizar la tarea'
                ];
                
                echo json_encode($respuesta);
                return;
                }
                // instanciamos la nueva tarea con el nuevo estado.
                $tarea = new tareas($_POST);
                $tarea->proyectoId = $proyecto->id;
                $resultado = $tarea->guardar();
                // lo integramos al virtual DOM
                if($resultado){
                    $respuesta =[
                    'tipo'=>'exito',
                    'id'=> $tarea->id,
                    'proyectoId' =>$proyecto->id,
                    'mensaje'=> 'actualizado correctamente',
                    ]; 
                    echo json_encode(['respuesta'=>$respuesta]);
                } 
        } 
    }
    public static function eliminar(){
        session_start();
        isAuth();

      if($_SERVER['REQUEST_METHOD']==='POST'){
        // primero validar el proyecto.
        //buscamos el proyecto con la url que tiene el post
        $proyecto = proyecto::where('url', $_POST['proyectoId']);
        if(!$proyecto || $proyecto->propietarioId != $_SESSION['id']){
            // si no existe un proyecto, creamos una respuesta para cliente.
            $respuesta =[
                'tipo'  => 'error',
                'mensaje' => 'hubo un error al eliminar la tarea',
            ];
            // la mandamos en formato json.
            echo json_encode($respuesta);
            return; //esto para que no se cruze con el demás codigo
        }

            //ya que paso las validaciones  instanciamos la tarea.
                $tarea = new tareas($_POST);
                $resultado = $tarea->eliminar();

                $resultado =[
                    'resultado' => $resultado,
                    'mensaje' => 'eliminado correctamente',
                    'tipo' => 'exito',
                ];


            // esta es la respuesta que se envia del servidor al cliente en formato json
            echo json_encode(['resultado' => $resultado]);
        } 
    }
}