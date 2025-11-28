<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = htmlspecialchars($_POST['nombre']);
    $telefono = htmlspecialchars($_POST['telefono']);
    $correo = htmlspecialchars($_POST['correo']);
    $mensaje = htmlspecialchars($_POST['mensaje']);

    try {
        // Configuración del servidor SMTP de Gmail
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;

        // TU CUENTA DE GMAIL
        $mail->Username = 'jasbar2305@gmail.com';
        $mail->Password = 'mwvo ftfm pfta vlyn';

        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

          // Remitente y destinatario
        $mail->setFrom('tucorreo@gmail.com', 'Formulario Web');
        $mail->addAddress('tucorreo@gmail.com', 'Mi nombre');

        $mail->isHTML(true);
        $mail->Subject = 'Nuevo formulario recibido';
        $mail->Body    = "
            <h2>Formulario de Registro</h2>
            <p><strong>Nombre:</strong> $nombre $apellido</p>
            <p><strong>Email:</strong> $correo</p>
            <p><strong>Teléfono:</strong> $telefono</p>
            <p><strong>Mensaje:</strong><br>$mensaje</p>
        ";


        $mail->send();
        echo "El mensaje ha sido enviado correctamente.";
    } catch (Exception $e) {
        echo "Error al enviar el mensaje: {$mail->ErrorInfo}";
    }
}
?>
