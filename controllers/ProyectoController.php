<?php

namespace Controllers;

use Model\proyecto;
use Model\usuario;
use MVC\Router;

    class ProyectoController{
        
        public static function index(Router $router){
            // para poder pasar la session de una vista a otra, tienes que iniciarla en cada controller
            //que ocupes, así la session que es una variable global pasa a cada vista con controller diferente.
            //en php.ini puedes modificar el tiempo de la sesion.
            session_start();
            isAuth();
            $id = $_SESSION['id'];
            $proyectos = proyecto::belongsTo('propietarioId', $id);

            $router->render('dashboard/index',[
                'titulo'=> 'proyectos',
                'proyectos'=> $proyectos,
            ]);
        }

        public static function crear(Router $router){
            session_start();
            isAuth();
            $alertas = [];

            if($_SERVER['REQUEST_METHOD']==='POST'){
                $proyecto = new proyecto($_POST);
                //validacion.
                $alertas = $proyecto->validarProyecto();

                if(empty($alertas)){
                    // generar un token unico o url unica.
                    $hash = md5(uniqid());
                    $proyecto->url = $hash;
                    // almacenar el creado del proyecto
                    $proyecto->propietarioId = $_SESSION['id'];
                    // si no pasa alertas, entonces guardamos.
                    $proyecto->guardar();

                    header('Location: /proyecto?url='.$proyecto->url);
                }
            }
            $router->render('dashboard/crear-proyecto',[
                'alertas'=> $alertas,
                'titulo'=> 'crear',
            ]);
        }
 
           public static function perfil(Router $router){
            session_start();
            isAuth();
            $usuario = usuario::find($_SESSION['id']);
            $alertas = [];
            if($_SERVER['REQUEST_METHOD']=='POST'){
                $usuario->sincronizar($_POST);
                $alertas = $usuario->validar_perfil();
                if(empty($alertas)){
                    $existeUsuario = usuario::where('email', $usuario->email);

                    if($existeUsuario && $existeUsuario->id !== $usuario->id){
                        usuario::setAlerta('error', 'el correo ya tiene un usuario asignado');
                    } else{
                        // guardar el usuario.
                        $usuario->guardar();
                        usuario::setAlerta('exito', 'guardado correctamente');
                        // reescribir la variable de sesion-
                        $_SESSION['nombre'] = $usuario->nombre;
                        $_SESSION['email'] = $usuario->email;
                    }
                    $alertas = $usuario->getAlertas();
                    }     
            }
            
            $router->render('dashboard/perfil',[
                'titulo'=> 'perfil',
                'alertas' => $alertas,
                'usuario'=> $usuario,
            ]);
        }

        public static function proyecto(Router $router){
            session_start();
            isAuth();
            //revisar la persona que lo creo
            $url = s($_GET['url']);
            if(!$url)header('Location: /dashboard');
            $proyecto = proyecto::where('url', $url);
             if(!$proyecto){
                header('Location: /dashboard');
                exit;   
            }
            if($proyecto->propietarioId !== $_SESSION['id']){
                header('Location: /dashboard');
                exit;
            }
            
            

            
            $router->render('dashboard/proyecto',[
                'titulo' => $proyecto->proyecto,
            ]);
        }

        public static function cambiarPassword(Router $router){
            session_start();
            isAuth();
            $alertas = [];
            if($_SERVER['REQUEST_METHOD']==='POST'){
                $usuario = usuario::find($_SESSION['id']);
                // sincronizar.
                $usuario->sincronizar($_POST);
                $alertas = $usuario->nuevoPassword();                
                if(empty($alertas)){
                    $resultado = $usuario->comprobarPassword();
                    if($resultado){
                        //asignamos el nuevo password
                        $usuario->password = $usuario->passwordNuevo;
                        //eliminamos propiedades no necesarias
                        unset($usuario->passwordActual);
                        unset($usuario->passwordNuevo);
                        // hasheamos.
                        $usuario->hashPassword();
                        $resultado = $usuario->guardar();

                        if($resultado){
                            usuario::setAlerta('exito', 'password guardado correctamente');
                        }

                    }else{
                        usuario::setAlerta('error','el password no es correcto');
                    }
                    $alertas = $usuario::getAlertas();
                }
            }


               $router->render('dashboard/cambiarPassword',[
                'titulo' => 'cambiar password',
                'alertas' => $alertas
            ]);
        }
    } 