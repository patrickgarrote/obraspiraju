<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/autoload.php';

$mail = new PHPMailer(true);
$mail->SMTPDebug = 2;

try {

    // Configuração SMTP do Gmail
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'chamadosobraspiraju@gmail.com';
    $mail->Password   = 'udni iyoz zodm pysf';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // Remetente
    $mail->setFrom(
        'chamadosobraspiraju@gmail.com',
        'Chamados Obras'
    );

    // Destinatário
    $mail->addAddress(
        'chamadosobraspiraju@gmail.com'
    );

    // Configuração da mensagem
    $mail->isHTML(true);
    $mail->CharSet = 'UTF-8';

    $mail->Subject = 'Teste - Sistema de Chamados';

    $mail->Body = '
        <h2>Teste de envio</h2>
        <p>Este e-mail foi enviado pelo sistema de Chamados Obras.</p>
        <p><strong>PHPMailer está funcionando!</strong></p>
    ';

    $mail->send();

    echo 'E-mail enviado com sucesso!';

} catch (Exception $e) {

    echo 'Erro ao enviar e-mail: ' . $mail->ErrorInfo;

}