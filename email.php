<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/autoload.php';

$mail = new PHPMailer(true);

try {
    //$mail->isSMTP();
    $mail->SMTPDebug = 0;
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'chamadosobraspiraju@gmail.com';
    $mail->Password = 'PirajuObras123@';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;
    $mail->setFrom(
        'chamadosobraspiraju@gmail.com',
        'Chamados Obras'
    );

    $mail->addAddress(
        'chamadosobraspiraju@gmail.com'
    );

    $mail->isHTML(true);

    $mail->CharSet = 'UTF-8';

    $mail->Subject = 'Teste - Sistema de Chamados';

    $mail->Body = '
        <h2>Teste de envio</h2>

        <p>
            Este e-mail foi enviado pelo sistema
            de Chamados Obras.
        </p>

        <p>
            <strong>PHPMailer está funcionando!</strong>
        </p>
    ';

    $mail->send();

    echo 'E-mail enviado com sucesso!';


} catch (Exception $e) {

    echo 'Erro ao enviar e-mail: ' . $mail->ErrorInfo;

}
?>