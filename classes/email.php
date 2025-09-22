<?php

namespace classes;
use PHPMailer\PHPMailer\PHPMailer;

    class email{
        protected $email;
        protected $nombre;
        protected $token;

        public function __construct($email, $nombre, $token)
        {
            $this->email = $email;
            $this->nombre = $nombre;
            $this->token = $token;

        }

        public function EnviarConfirmacion(){
            $mailer = new PHPMailer();
            $mailer->isSMTP();
            $mailer->Host = 'sandbox.smtp.mailtrap.io';
            $mailer->SMTPAuth = true;
            $mailer->Port = 2525;
            $mailer->Username = 'b3d48b1f64d27b';
            $mailer->Password = '8f42929154c577';

            $mailer->setFrom('cuentas@uptask.com');
            $mailer->addAddress('cuentas@uptask.com','uptask.com');
            $mailer->Subject='confirma tu cuenta';
            $mailer->isHTML(TRUE);
            $mailer->CharSet = 'UTF-8';
            
            // creacion de contenido.
            $contenido  = '<html>';
            $contenido .= "<p><strong>Hola'.$this->nombre. '</strong>
                            has creado tu cuenta en uptask, solo confirma el siguiente enlace</p>";

            $contenido .= "<p>presiona aquí: <a href='http://localhost:3000/confirmar?token=" .$this->token .
                            "'>Confirmar cuenta</a></p>";
            $contenido .= "<p>si tu no creaste la cuenta, puedes eliminar el mensaje </p>";
            $contenido .= '</html>';

            // enviar y anexar el contenido.
            $mailer->Body = $contenido;
            $mailer->send();
        }
        public function EnviarInstrucciones(){
            $mailer = new PHPMailer();
            $mailer->isSMTP();
            $mailer->Host = 'sandbox.smtp.mailtrap.io';
            $mailer->SMTPAuth = true;
            $mailer->Port = 2525;
            $mailer->Username = 'b3d48b1f64d27b';
            $mailer->Password = '8f42929154c577';

            $mailer->setFrom('cuentas@uptask.com');
            $mailer->addAddress('cuentas@uptask.com','uptask.com');
            $mailer->Subject='Restablece tu password';
            $mailer->isHTML(TRUE);
            $mailer->CharSet = 'UTF-8';
            
            // creacion de contenido.
            $contenido  = '<html>';
            $contenido .= "<p><strong>Hola'.$this->nombre. '</strong>
                            estos seran los pasos para restablecer tu password</p>";

            $contenido .= "<p>presiona aquí: <a href='http://localhost:3000/restablecer?token=" .$this->token .
                            "'>Restablecer password</a></p>";
            $contenido .= "<p>si tu no creaste la cuenta, puedes eliminar el mensaje </p>";
            $contenido .= '</html>';

            // enviar y anexar el contenido.
            $mailer->Body = $contenido;
            $mailer->send();
        }


    }