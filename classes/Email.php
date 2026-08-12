<?php

namespace Classes;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Email
{

    public $email;
    public $nombre;
    public $token;
    public $error = '';

    public function __construct($email, $nombre, $token)
    {
        $this->email = $email;
        $this->nombre = $nombre;
        $this->token = $token;
    }

    public function enviarConfirmacion()
    {

        try {
            // create a new object
            $mail = new PHPMailer();
            $mail->isSMTP();
            $mail->SMTPDebug = 0; // Cambiar a 2 o 3 para debug
            $mail->Host = $_ENV['EMAIL_HOST'];
            $mail->SMTPAuth = true;
            $mail->Port = $_ENV['EMAIL_PORT'];
            $mail->Username = $_ENV['EMAIL_USER'];
            $mail->Password = $_ENV['EMAIL_PASS'];
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

            $mail->setFrom('cuentas@devwebcamp.com');
            $mail->addAddress($this->email, $this->nombre);
            $mail->Subject = 'Confirma tu Cuenta';

            $host = $_ENV['SERVER_HOST'] ?? $_ENV['HOST'] ?? 'http://localhost';

            // Set HTML
            $mail->isHTML(TRUE);
            $mail->CharSet = 'UTF-8';

            $contenido = '<html>';
            $contenido .= "<p><strong>Hola " . $this->nombre .  "</strong> Has Registrado Correctamente tu cuenta en DevWebCamp; pero es necesario confirmarla</p>";
            $contenido .= "<p>Presiona aquí: <a href='" . $host . "/confirmar-cuenta?token=" . $this->token . "'>Confirmar Cuenta</a>";
            $contenido .= "<p>Si tu no creaste esta cuenta; puedes ignorar el mensaje</p>";
            $contenido .= '</html>';
            $mail->Body = $contenido;

            //Enviar el mail
            $mail->send();
            return true;
        } catch (Exception $e) {
            $this->error = $mail->ErrorInfo;
            error_log('Error enviando email de confirmación: ' . $this->error);
            return false;
        }
    }

    public function enviarInstrucciones()
    {

        try {
            // create a new object
            $mail = new PHPMailer();
            $mail->isSMTP();
            $mail->SMTPDebug = 0; // Cambiar a 2 o 3 para debug
            $mail->Host = $_ENV['EMAIL_HOST'];
            $mail->SMTPAuth = true;
            $mail->Port = $_ENV['EMAIL_PORT'];
            $mail->Username = $_ENV['EMAIL_USER'];
            $mail->Password = $_ENV['EMAIL_PASS'];
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

            $mail->setFrom('cuentas@devwebcamp.com');
            $mail->addAddress($this->email, $this->nombre);
            $mail->Subject = 'Reestablece tu password';

            $host = $_ENV['SERVER_HOST'] ?? $_ENV['HOST'] ?? 'http://localhost';

            // Set HTML
            $mail->isHTML(TRUE);
            $mail->CharSet = 'UTF-8';

            $contenido = '<html>';
            $contenido .= "<p><strong>Hola " . $this->nombre .  "</strong> Has solicitado reestablecer tu password, sigue el siguiente enlace para hacerlo.</p>";
            $contenido .= "<p>Presiona aquí: <a href='" . $host . "/reestablecer?token=" . $this->token . "'>Reestablecer Password</a>";
            $contenido .= "<p>Si tu no solicitaste este cambio, puedes ignorar el mensaje</p>";
            $contenido .= '</html>';
            $mail->Body = $contenido;

            //Enviar el mail
            $mail->send();
            return true;
        } catch (Exception $e) {
            $this->error = $mail->ErrorInfo;
            error_log('Error enviando instrucciones de re: ' . $this->error);
            return false;
        }
    }
}
