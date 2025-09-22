<?php
namespace Model;

class usuario extends ActiveRecord{
    protected static $tabla = 'usuarios';
    protected static $columnasDB = ['id', 'nombre', 'email', 'password', 'token', 'confirmado'];

    public function __construct($args = [])
    {
        // crea un espejo de lo que hay en la base de datos con el constructor
        $this->id = $args['id']??null;
        $this->nombre = $args['nombre'] ?? '';
        $this->email = $args['email'] ?? '';
        $this->password = $args['password'] ?? '';
        $this->password2 = $args['password2'] ?? ''; //este solo sirve de comprobacion
        $this->passwordActual = $args['passwordActual'] ?? '';
        $this->passwordNuevo = $args['passwordNuevo'] ?? '';
        $this->token = $args['token'] ?? '';
        $this->confirmado = $args['confirmado'] ?? 0;
    }
    
    public function validarLogin(){
        if(!$this->email){
            self::$alertas['error'][] = 'el email debe ser obligatorio';
        }
        if(!filter_var($this->email, FILTER_VALIDATE_EMAIL)){
            self::$alertas['error'][] = 'Email no valido';
        }
        if(!$this->password){
            self::$alertas['error'][] = 'el password no puede ir vacio';
        } 
        return self::$alertas;
    }
    // validacion para cuentas nuevas.
    public function validarCuentaNueva(){
        if(!$this->nombre){
            self::$alertas['error'][] = 'el nombre es obligatorio';
        }
        if(!$this->email){
            self::$alertas['error'][] = 'el email debe ser obligatorio';
        }
        if(!$this->password){
            self::$alertas['error'][] = 'el password no puede ir vacio';
        }
        if(strlen($this->password) < 6){
            self::$alertas['error'][] = 'el password debe tener al menos 6 caracteres';
        }
        if($this->password !== $this->password2){
            self::$alertas['error'][] = 'los password son diferentes';
        }

        return self::$alertas;
    }
    // hashear password
    public function hashPassword(){
        $this->password = password_hash($this->password, PASSWORD_BCRYPT);
    }
    // crear token
    public function crearToken(){
        // $prefijo = "ITSX";
        // $unico = strtoupper(substr(uniqid(), -4));
        // $this->token = $prefijo . $unico; así se crea id unicos.

        $this->token = uniqid();
    }
    // valida email
    public function validarEmail(){
        if(!$this->email){
            self::$alertas['error'][] = 'el email es obligatorio';
        }
        // filtro de php
        if(!filter_var($this->email, FILTER_VALIDATE_EMAIL)){
            self::$alertas['error'][] = 'Email no valido';
        }
        return self::$alertas;
    }
    public function validarPassword(){
        if(!$this->password){
            self::$alertas['error'][] = 'el password no puede ir vacio';
        }
        if(strlen($this->password) < 6){
            self::$alertas['error'][] = 'el password debe tener al menos 6 caracteres';
        }
        
        return self::$alertas;
    }

    public function validar_perfil()  {
        if(!$this->nombre){
            self::$alertas['error'][] = 'el nombre es obligatorio';
        }
        if(!$this->email){
            self::$alertas['error'][] = 'el email debe ser obligatorio';
        }
        return self::$alertas;
    }

    public function nuevoPassword(){
        if(!$this->passwordActual){
            self::$alertas ['error'][] = 'el password actual es obligatorio';
        }
         if(!$this->passwordNuevo){
            self::$alertas ['error'][] = 'el password nuevo no puede vacio';
        }
          if(strlen($this->passwordNuevo) < 6){
            self::$alertas ['error'][] = 'el password debe contener al menos 6 caracteres';
        }

        return self::$alertas;
    }
    public function comprobarPassword(){
        return password_verify($this->passwordActual, $this->password);
    }
   

}