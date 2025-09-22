<?php
namespace Controllers;

use classes\email;
use Model\usuario;
use MVC\Router;

class LoginController {
    // metodo de login
    public static function login(Router $router){
        $alertas = [];
        if($_SERVER['REQUEST_METHOD']=='POST'){
            $auth = new usuario($_POST);
            $alertas = $auth->validarLogin();
            if(empty($alertas)){
                // verificar si el usuario existe
                $usuario = usuario::where('email', $auth->email);
                if(!$usuario || !$usuario->confirmado){
                    usuario::setAlerta('error', 'el usuario no existe o no está confirmado');
                }else{
                    // si el usuario existe, comprobar su password.
                    if(password_verify($_POST['password'], $usuario->password)){
                        // iniciar sesion.
                        session_start();
                        // pasamos datos dentro del arreglo de session.
                        $_SESSION['id'] = $usuario->id;
                        $_SESSION['nombre'] = $usuario->nombre;
                        $_SESSION['email'] = $usuario->email;
                        $_SESSION['login'] = true;
                        // redireccionamos a
                        header('Location: /dashboard');
                    }else{
                        usuario::setAlerta('error', 'password incorrecto');
                    }
                }

            }
        }
        $alertas = usuario::getAlertas();
        //renderizamos la vista.
        $router->render('auth/login',[
            // pasamos un arreglo de informacion a la vista.
            'titulo' => 'Iniciar Sesion',
            'alertas' => $alertas,
        ]); 
    }
    // metodo login
    public static function logout(){
        session_start();
        $_SESSION = [];
        header('location: /');
    }
    // crear cuenta.
    public static function crear(Router $router){
        // instanciamos el usuario
        $usuario = new usuario;

        if($_SERVER['REQUEST_METHOD']=='POST'){
            $alertas = [];
            // sincronizamos los datos que mete el usuario con los input con el metodo ya dado.
            // tomamos lo que nos manda el post
            $usuario->sincronizar($_POST); 
            // validamos las alertas.
            $alertas = $usuario->validarCuentaNueva();

            // validar que alertas este vacio
            if(empty($alertas)){

                   // validar que el usuario este registrado
              $existeUsuario = usuario::where('email', $usuario->email);
                if($existeUsuario){
                    usuario::setAlerta('error', 'El usuario ya está registrado');
                    $alertas = usuario::getAlertas();
                }else{
                    // hashear el password usuario.
                    $usuario->hashPassword();
                    // con unset eliminamos lo que tengamos en nuestro modelo de activerecord
                    unset($usuario->password2);
                    // creamos el token
                    $usuario->crearToken();
                    // creamos usuario.
                   $resultado = $usuario->guardar();
                   //enviar email
                   $email = new email($usuario->email, $usuario->nombre, $usuario->token);
                   $email->EnviarConfirmacion();
                   
                   if($resultado){
                    header('Location: /mensaje');
                   }
                    
                }

            }
        }
        $router->render('auth/crear',[
            // podemos pasar variables y cadenas a nuestras vistas renderizadas
            'titulo'=>'crea tu cuenta en uptask',
            'usuario'=> $usuario,
            'alertas' => $alertas,
        ]);
    }

    public  static function olvide(Router $router){
        $alertas = [];
        
        if($_SERVER['REQUEST_METHOD']==='POST'){
            $usuario = new usuario($_POST);
            $alertas = $usuario->validarEmail();
            // si no hay alertas.
            if(empty($alertas)){
                $usuario = usuario::where('email', $usuario->email);
                // si encontro el usuario
                if($usuario && $usuario->confirmado){
                    // generar nuevo token.
                    $usuario->crearToken();
                    unset($usuario->password2);
                    // actualizar el usuario
                    $usuario->guardar();
                    // enviar email
                    $email = new email($usuario->email, $usuario->nombre, $usuario->token);
                    $email->enviarInstrucciones();
                    // imprimir alerta.
                    usuario::setAlerta('exito', 'hemos enviado las instrucciones a tu email');


                }else{
                    usuario::setAlerta('error', 'el usuario o no está confirmado');
                }
                $alertas = usuario::getAlertas();
            }
        }



        $router->render('auth/olvide',[
            'titulo'=>'recupera tu password',
            'alertas'=> $alertas,
        ]);
    }

    public static function restablecer(Router $router){
        // así manipulamos los tokens.
        $token = s($_GET['token']);  
        $mostrar = true;
        if(!$token){
            header('Location: /');
        }      
        // identificar el usuario con el token

        $usuario = usuario::where('token', $token);
         if(empty($usuario)){
            usuario::setAlerta('error','token no valido del usuario');
            $mostrar = false;
         }
        //  si el usuario esta validado recoger el post.
        if($_SERVER['REQUEST_METHOD']=='POST'){
            //añadir el nuevo password.
            $usuario->sincronizar($_POST);
            //validar el usuario.
            $alertas = $usuario->validarPassword();

            if(empty($alertas)){
                // hasheamos el nuevo password.
                $usuario->hashPassword();
                unset($usuario->password2);
                //eliminamos el token
                $usuario->token = null;
                //guardamos
                $resultado = $usuario->guardar();
                //redireccionamos
                if($resultado){
                    header('Location: /');
                }
            }
        }
        $alertas = usuario::getAlertas();
        $router->render('auth/restablecer',[
            'titulo'=>'restablece tu password',
            'alertas'=>$alertas,
            'mostrar'=>$mostrar,
        ]);
    }



    public static function mensaje(Router $router){
        $router->render('auth/mensaje',[
            'titulo'=>'mensaje confirmar',
        ]);
    }
    public static function confirmar(Router $router){
        $token = s($_GET['token']);

        if(!$token){
            header('Location: /');
        }
        // encontrar al usuario con token 
        $usuario = usuario::where('token', $token);
        if(empty($usuario)){
            // si no hay un usuario
            usuario::setAlerta('error', 'usuario no valido');
        }else{
            // si hay un usuario.
            $usuario->confirmado = 1;
            $usuario->token = null;
            unset($usuario->password2);

            $usuario->guardar();

            usuario::setAlerta('exito', 'cuenta comprobada correctamente');
        }

        $alertas = usuario::getAlertas();

        $router->render('auth/confirmar',[
            'titulo'=> 'confirmar cuenta',
            'token' => $token,
            'alertas' => $alertas,
        ]); 
    }


}